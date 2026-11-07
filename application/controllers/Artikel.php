<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Artikel extends CI_Controller {

    public function __construct() {
        parent::__construct();
    }

    /**
     * Halaman Daftar Artikel Publik
     */
    public function index() {
        $search = $this->input->get('cari', TRUE);
        $category_slug = $this->input->get('kategori', TRUE);
        $page = max(1, (int)$this->input->get('page', TRUE));
        $limit = 6;
        $offset = ($page - 1) * $limit;

        $total_articles = $this->Article_model->count_published_articles($search, $category_slug);
        $articles = $this->Article_model->get_published_articles($limit, $offset, $search, $category_slug);
        $categories = $this->Article_category_model->get_categories();
        $recent_articles = $this->Article_model->get_recent_articles(4);
        $about = $this->About_model->get_about_info();

        $current_category = null;
        if (!empty($category_slug)) {
            $current_category = $this->Article_category_model->get_by_slug($category_slug);
        }

        $total_pages = ceil($total_articles / $limit);

        $data = [
            'title' => (!empty($current_category) ? 'Artikel ' . $current_category['name'] : 'Artikel & Edukasi Kesehatan') . ' - RSIA PUTI BUNGSU',
            'meta_description' => 'Kumpulan artikel edukasi kehamilan, kesehatan ibu dan anak, tips persalinan, dan berita terbaru dari RSIA PUTI BUNGSU.',
            'page_active' => 'artikel',
            'articles' => $articles,
            'categories' => $categories,
            'recent_articles' => $recent_articles,
            'search' => $search,
            'category_slug' => $category_slug,
            'current_category' => $current_category,
            'total_articles' => $total_articles,
            'current_page' => $page,
            'total_pages' => $total_pages,
            'about' => $about
        ];

        $this->load->view('layouts/header', $data);
        $this->load->view('layouts/top_bar', $data);
        $this->load->view('layouts/navbar', $data);
        $this->load->view('artikel/index', $data);
        $this->load->view('layouts/footer', $data);
    }

    /**
     * Halaman Detail Artikel
     */
    public function detail($slug = null) {
        if (empty($slug)) {
            $slug = $this->uri->segment(2);
        }
        if (empty($slug)) {
            show_404();
        }

        $is_admin = (bool)$this->session->userdata('admin_logged_in');
        $article = $this->Article_model->get_by_slug($slug, $is_admin);

        if (!$article) {
            show_404();
        }

        // Render Markdown to Safe HTML
        $article_html = markdown_to_html($article['content_markdown']);
        $reading_time = estimate_reading_time($article['content_markdown']);

        // Related Articles in same category
        $related_articles = $this->Article_model->get_related_articles($article['category_id'], $article['id'], 3);
        $categories = $this->Article_category_model->get_categories();
        $recent_articles = $this->Article_model->get_recent_articles(4);
        $about = $this->About_model->get_about_info();

        $data = [
            'title' => $article['title'] . ' - RSIA PUTI BUNGSU',
            'meta_description' => $article['excerpt'],
            'og_title' => $article['title'],
            'og_description' => $article['excerpt'],
            'og_image' => base_url($article['cover_image']),
            'canonical_url' => site_url('artikel/' . $article['slug']),
            'page_active' => 'artikel',
            'article' => $article,
            'article_html' => $article_html,
            'reading_time' => $reading_time,
            'related_articles' => $related_articles,
            'categories' => $categories,
            'recent_articles' => $recent_articles,
            'about' => $about,
            'is_preview' => ($article['status'] === 'draft' || strtotime($article['published_at']) > time())
        ];

        $this->load->view('layouts/header', $data);
        $this->load->view('layouts/top_bar', $data);
        $this->load->view('layouts/navbar', $data);
        $this->load->view('artikel/detail', $data);
        $this->load->view('layouts/footer', $data);
    }

    /**
     * Preview artikel khusus admin berdasarkan ID
     */
    public function preview($id = null) {
        if (!$this->session->userdata('admin_logged_in') || empty($id)) {
            redirect('admin/login');
        }

        $article = $this->Article_model->get_by_id($id);
        if (!$article) {
            show_404();
        }

        $article_html = markdown_to_html($article['content_markdown']);
        $reading_time = estimate_reading_time($article['content_markdown']);
        $related_articles = $this->Article_model->get_related_articles($article['category_id'], $article['id'], 3);
        $categories = $this->Article_category_model->get_categories();
        $recent_articles = $this->Article_model->get_recent_articles(4);
        $about = $this->About_model->get_about_info();

        $data = [
            'title' => '[PREVIEW] ' . $article['title'] . ' - RSIA PUTI BUNGSU',
            'page_active' => 'artikel',
            'article' => $article,
            'article_html' => $article_html,
            'reading_time' => $reading_time,
            'related_articles' => $related_articles,
            'categories' => $categories,
            'recent_articles' => $recent_articles,
            'about' => $about,
            'is_preview' => true
        ];

        $this->load->view('layouts/header', $data);
        $this->load->view('layouts/top_bar', $data);
        $this->load->view('layouts/navbar', $data);
        $this->load->view('artikel/detail', $data);
        $this->load->view('layouts/footer', $data);
    }
}
