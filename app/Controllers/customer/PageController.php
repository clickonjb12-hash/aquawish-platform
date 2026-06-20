<?php
/**
 * Page Controller
 * Handles static and dynamic pages
 */

class PageController extends Controller {
    public function show($slug = null) {
        if (!$slug) {
            return $this->redirect(baseUrl('/'));
        }

        $page = Page::bySlugPublished($slug);

        if (!$page) {
            http_response_code(404);
            return $this->view('customer/pages/404', [
                'pageTitle' => 'Page Not Found'
            ]);
        }

        return $this->view('customer/pages/show', [
            'pageTitle' => $page['title'],
            'page' => $page,
            'metaTitle' => $page['meta_title'] ?? $page['title'],
            'metaDescription' => $page['meta_description']
        ]);
    }
}
