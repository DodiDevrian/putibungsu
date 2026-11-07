<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Article_model extends CI_Model {

    private $table = 'articles';

    public function __construct() {
        parent::__construct();
    }

    /**
     * Get published articles for public website
     */
    public function get_published_articles($limit = 9, $offset = 0, $search = null, $category_slug = null) {
        $this->db->select('articles.*, article_categories.name as category_name, article_categories.slug as category_slug');
        $this->db->from($this->table);
        $this->db->join('article_categories', 'article_categories.id = articles.category_id', 'left');
        $this->db->where('articles.status', 'published');
        $this->db->where('articles.published_at <=', date('Y-m-d H:i:s'));

        if (!empty($search)) {
            $this->db->group_start();
            $this->db->like('articles.title', $search);
            $this->db->or_like('articles.excerpt', $search);
            $this->db->or_like('articles.content_markdown', $search);
            $this->db->group_end();
        }

        if (!empty($category_slug)) {
            $this->db->where('article_categories.slug', $category_slug);
        }

        $this->db->order_by('articles.published_at', 'DESC');
        if ($limit !== null) {
            $this->db->limit($limit, $offset);
        }

        $query = $this->db->get();
        return $query->result_array();
    }

    /**
     * Count total published articles for pagination
     */
    public function count_published_articles($search = null, $category_slug = null) {
        $this->db->from($this->table);
        $this->db->join('article_categories', 'article_categories.id = articles.category_id', 'left');
        $this->db->where('articles.status', 'published');
        $this->db->where('articles.published_at <=', date('Y-m-d H:i:s'));

        if (!empty($search)) {
            $this->db->group_start();
            $this->db->like('articles.title', $search);
            $this->db->or_like('articles.excerpt', $search);
            $this->db->or_like('articles.content_markdown', $search);
            $this->db->group_end();
        }

        if (!empty($category_slug)) {
            $this->db->where('article_categories.slug', $category_slug);
        }

        return $this->db->count_all_results();
    }

    /**
     * Get article by slug
     */
    public function get_by_slug($slug, $allow_draft = false) {
        $this->db->select('articles.*, article_categories.name as category_name, article_categories.slug as category_slug');
        $this->db->from($this->table);
        $this->db->join('article_categories', 'article_categories.id = articles.category_id', 'left');
        $this->db->where('articles.slug', $slug);

        if (!$allow_draft) {
            $this->db->where('articles.status', 'published');
            $this->db->where('articles.published_at <=', date('Y-m-d H:i:s'));
        }

        $query = $this->db->get();
        return $query->row_array();
    }

    /**
     * Get article by ID (for admin/preview)
     */
    public function get_by_id($id) {
        $this->db->select('articles.*, article_categories.name as category_name, article_categories.slug as category_slug');
        $this->db->from($this->table);
        $this->db->join('article_categories', 'article_categories.id = articles.category_id', 'left');
        $this->db->where('articles.id', $id);
        $query = $this->db->get();
        return $query->row_array();
    }

    /**
     * Get related articles by category
     */
    public function get_related_articles($category_id, $exclude_id, $limit = 3) {
        $this->db->select('articles.*, article_categories.name as category_name, article_categories.slug as category_slug');
        $this->db->from($this->table);
        $this->db->join('article_categories', 'article_categories.id = articles.category_id', 'left');
        $this->db->where('articles.status', 'published');
        $this->db->where('articles.published_at <=', date('Y-m-d H:i:s'));
        $this->db->where('articles.id !=', $exclude_id);

        if (!empty($category_id)) {
            $this->db->where('articles.category_id', $category_id);
        }

        $this->db->order_by('articles.published_at', 'DESC');
        $this->db->limit($limit);
        $query = $this->db->get();
        return $query->result_array();
    }

    /**
     * Get recent articles for home page or sidebar
     */
    public function get_recent_articles($limit = 3) {
        $this->db->select('articles.*, article_categories.name as category_name, article_categories.slug as category_slug');
        $this->db->from($this->table);
        $this->db->join('article_categories', 'article_categories.id = articles.category_id', 'left');
        $this->db->where('articles.status', 'published');
        $this->db->where('articles.published_at <=', date('Y-m-d H:i:s'));
        $this->db->order_by('articles.published_at', 'DESC');
        $this->db->limit($limit);
        $query = $this->db->get();
        return $query->result_array();
    }

    /**
     * Get all articles for Admin dashboard with filters
     */
    public function get_all_admin_articles($search = null, $category_id = null, $status = null, $order_by = 'created_at', $order_dir = 'DESC') {
        $this->db->select('articles.*, article_categories.name as category_name, admin_users.full_name as admin_author');
        $this->db->from($this->table);
        $this->db->join('article_categories', 'article_categories.id = articles.category_id', 'left');
        $this->db->join('admin_users', 'admin_users.id = articles.admin_id', 'left');

        if (!empty($search)) {
            $this->db->group_start();
            $this->db->like('articles.title', $search);
            $this->db->or_like('articles.author_name', $search);
            $this->db->group_end();
        }

        if (!empty($category_id)) {
            $this->db->where('articles.category_id', $category_id);
        }

        if (!empty($status)) {
            $this->db->where('articles.status', $status);
        }

        $valid_cols = ['created_at', 'published_at', 'title', 'id'];
        $order_by = in_array($order_by, $valid_cols) ? 'articles.' . $order_by : 'articles.created_at';
        $order_dir = (strtoupper($order_dir) === 'ASC') ? 'ASC' : 'DESC';

        $this->db->order_by($order_by, $order_dir);
        $query = $this->db->get();
        return $query->result_array();
    }

    /**
     * Create unique slug from title
     */
    public function create_unique_slug($title, $exclude_id = null) {
        $slug = url_title(strtolower(trim($title)), '-', true);
        if (empty($slug)) {
            $slug = 'artikel-' . time();
        }

        $original_slug = $slug;
        $counter = 1;

        while ($this->slug_exists($slug, $exclude_id)) {
            $slug = $original_slug . '-' . $counter;
            $counter++;
        }

        return $slug;
    }

    /**
     * Check if slug exists
     */
    public function slug_exists($slug, $exclude_id = null) {
        $this->db->where('slug', $slug);
        if ($exclude_id !== null) {
            $this->db->where('id !=', $exclude_id);
        }
        return $this->db->count_all_results($this->table) > 0;
    }

    /**
     * Insert new article
     */
    public function insert($data) {
        $data['created_at'] = date('Y-m-d H:i:s');
        $data['updated_at'] = date('Y-m-d H:i:s');
        $this->db->insert($this->table, $data);
        return $this->db->insert_id();
    }

    /**
     * Update article
     */
    public function update($id, $data) {
        $data['updated_at'] = date('Y-m-d H:i:s');
        $this->db->where('id', $id);
        return $this->db->update($this->table, $data);
    }

    /**
     * Delete article
     */
    public function delete($id) {
        $this->db->where('id', $id);
        return $this->db->delete($this->table);
    }

    /**
     * Get count of articles for admin stats
     */
    public function get_stats() {
        return [
            'total' => $this->db->count_all($this->table),
            'published' => $this->db->where('status', 'published')->count_all_results($this->table),
            'draft' => $this->db->where('status', 'draft')->count_all_results($this->table)
        ];
    }
}

