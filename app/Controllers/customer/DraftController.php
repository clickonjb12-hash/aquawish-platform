<?php
/**
 * Draft Controller
 * Handles draft save, load, and delete operations
 */

class DraftController extends Controller {
    public function save() {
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
            'order_id' => $data['order_id'] ?? null,
            'updated_at' => date('Y-m-d H:i:s')
        ];

        // Update existing draft or create new one
        if (!empty($data['draft_id'])) {
            $draft = Draft::find($data['draft_id']);
            if ($draft && $draft['user_id'] == $userId) {
                $draft->fill($draftData)->save();
                return $this->json([
                    'success' => true,
                    'message' => 'Draft updated',
                    'draft_id' => $draft['id']
                ]);
            }
        }

        // Create new draft
        $draft = Draft::create($draftData);
        return $this->json([
            'success' => true,
            'message' => 'Draft created',
            'draft_id' => $draft['id']
        ]);
    }

    public function show($id) {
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
                'canvas' => json_decode($draft['canvas_data'], true) ?? [],
                'template_id' => $draft['template_id'],
                'order_id' => $draft['order_id'],
                'created_at' => $draft['created_at'],
                'updated_at' => $draft['updated_at']
            ]
        ]);
    }

    public function delete($id) {
        if (!Auth::check() || !$this->isDelete()) {
            return $this->json(['success' => false, 'message' => 'Invalid request'], 400);
        }

        $draft = Draft::find($id);
        if (!$draft || $draft['user_id'] != Auth::userId()) {
            return $this->json(['success' => false, 'message' => 'Not found'], 404);
        }

        if ($draft->delete()) {
            return $this->json(['success' => true, 'message' => 'Draft deleted']);
        }

        return $this->json(['success' => false, 'message' => 'Failed to delete draft'], 500);
    }

    public function list() {
        if (!Auth::check()) {
            return $this->json(['success' => false, 'message' => 'Unauthorized'], 401);
        }

        $drafts = Draft::forUser(Auth::userId());
        if (!is_array($drafts)) {
            $drafts = [];
        }

        $draftsData = array_map(function($draft) {
            return [
                'id' => $draft['id'],
                'name' => $draft['name'],
                'created_at' => $draft['created_at'],
                'updated_at' => $draft['updated_at']
            ];
        }, $drafts);

        return $this->json([
            'success' => true,
            'data' => $draftsData
        ]);
    }
}
