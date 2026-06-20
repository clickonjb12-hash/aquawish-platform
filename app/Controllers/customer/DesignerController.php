<?php
/**
 * Designer Controller
 * Handles label design interface with Fabric.js
 */

class DesignerController extends Controller {
    public function index() {
        if (!Auth::check()) {
            return $this->redirect(baseUrl('/login?redirect=/designer'));
        }

        $db = Database::getInstance();
        $userId = Auth::userId();

        $templates = Template::active();
        if (!is_array($templates)) {
            $templates = [];
        }

        $recentDrafts = Draft::forUser($userId);
        if (!is_array($recentDrafts)) {
            $recentDrafts = [];
        }

        return $this->view('customer/designer/index', [
            'pageTitle' => 'Label Designer',
            'templates' => $templates,
            'recentDrafts' => array_slice($recentDrafts, 0, 5)
        ]);
    }

    public function loadTemplate($id) {
        if (!Auth::check()) {
            return $this->json(['success' => false, 'message' => 'Unauthorized'], 401);
        }

        $template = Template::find($id);
        if (!$template) {
            return $this->json(['success' => false, 'message' => 'Template not found'], 404);
        }

        return $this->json([
            'success' => true,
            'data' => [
                'id' => $template['id'],
                'name' => $template['name'],
                'category' => $template['category'],
                'config' => json_decode($template['json_config'], true) ?? []
            ]
        ]);
    }

    public function editor($draftId = null) {
        if (!Auth::check()) {
            return $this->redirect(baseUrl('/login?redirect=/designer'));
        }

        $draft = null;
        if ($draftId) {
            $draft = Draft::find($draftId);
            if (!$draft || $draft['user_id'] != Auth::userId()) {
                return $this->redirect(baseUrl('/designer'));
            }
        }

        $templates = Template::active();
        if (!is_array($templates)) {
            $templates = [];
        }

        return $this->view('customer/designer/editor', [
            'pageTitle' => 'Design Your Labels',
            'draft' => $draft,
            'templates' => $templates
        ]);
    }

    public function saveDraft() {
        if (!Auth::check() || !$this->isPost()) {
            return $this->json(['success' => false, 'message' => 'Invalid request'], 400);
        }

        $data = $this->getJsonBody();
        $userId = Auth::userId();

        $draftData = [
            'user_id' => $userId,
            'name' => $data['name'] ?? 'Untitled Design',
            'canvas_data' => json_encode($data['canvas'] ?? []),
            'template_id' => $data['template_id'] ?? null,
            'order_id' => $data['order_id'] ?? null
        ];

        if (!empty($data['draft_id'])) {
            $draft = Draft::find($data['draft_id']);
            if ($draft && $draft['user_id'] == $userId) {
                $draft->fill($draftData)->save();
                return $this->json([
                    'success' => true,
                    'message' => 'Draft saved',
                    'draft_id' => $draft['id']
                ]);
            }
        }

        $draft = Draft::create($draftData);
        return $this->json([
            'success' => true,
            'message' => 'Draft created',
            'draft_id' => $draft['id']
        ]);
    }

    public function getDraft($id) {
        if (!Auth::check()) {
            return $this->json(['success' => false, 'message' => 'Unauthorized'], 401);
        }

        $draft = Draft::find($id);
        if (!$draft || $draft['user_id'] != Auth::userId()) {
            return $this->json(['success' => false, 'message' => 'Not found'], 404);
        }

        return $this->json([
            'success' => true,
            'data' => [
                'id' => $draft['id'],
                'name' => $draft['name'],
                'canvas' => json_decode($draft['canvas_data'], true),
                'template_id' => $draft['template_id'],
                'created_at' => $draft['created_at']
            ]
        ]);
    }

    public function preview() {
        if (!Auth::check() || !$this->isPost()) {
            return $this->json(['success' => false], 400);
        }

        $data = $this->getJsonBody();
        $canvasData = $data['canvas'] ?? [];

        return $this->json([
            'success' => true,
            'data' => [
                'preview' => 'data:image/png;base64,...',
                'canvas' => $canvasData
            ]
        ]);
    }

    public function submitDesign() {
        if (!Auth::check() || !$this->isPost()) {
            return $this->json(['success' => false], 400);
        }

        $data = $this->getJsonBody();
        $userId = Auth::userId();

        $draftData = [
            'user_id' => $userId,
            'name' => $data['name'] ?? 'Design',
            'canvas_data' => json_encode($data['canvas'] ?? []),
            'order_id' => $data['order_id'] ?? null
        ];

        $draft = Draft::create($draftData);

        return $this->json([
            'success' => true,
            'message' => 'Design submitted successfully',
            'draft_id' => $draft['id'],
            'redirect' => baseUrl('/orders/create?draft_id=' . $draft['id'])
        ]);
    }
}
