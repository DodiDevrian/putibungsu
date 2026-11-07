<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Article_category_model extends CI_Model {

    private $table = 'article_categories';

    public function __construct() {
        parent::__construct();
    }

    /**
     * Get all categories with total published articles count
     */
    public function get_categories() {
        $this->db->select('article_categories.*, COUNT(articles.id) as article_count');
        $this->db->from($this->table);
        $this->db->join('articles', 'articles.category_id = article_categories.id AND articles.status = "published"', 'left');
        $this->db->group_by('article_categories.id');
        $this->db->order_by('article_categories.name', 'ASC');
        $query = $this->db->get();
        return $query->result_array();
    }

    /**
     * Get all categories simple list (for admin dropdown)
     */
    public function get_all_categories() {
        $this->db->order_by('name', 'ASC');
        $query = $this->db->get($this->table);
        return $query->result_array();
    }

    /**
     * Get category by ID
     */
    public function get_by_id($id) {
        $this->db->where('id', $id);
        $query = $this->db->get($this->table);
        return $query->row_array();
    }

    /**
     * Get category by slug
     */
    public function get_by_slug($slug) {
        $this->db->where('slug', $slug);
        $query = $this->db->get($this->table);
        return $query->row_array();
    }

    /**
     * Check if slug exists (ignoring given ID)
     */
    public function slug_exists($slug, $exclude_id = null) {
        $this->db->where('slug', $slug);
        if ($exclude_id !== null) {
            $this->db->where('id !=', $exclude_id);
        }
        return $this->db->count_all_results($this->table) > 0;
    }

    /**
     * Insert new category
     */
    public function insert($data) {
        $data['created_at'] = date('Y-m-d H:i:s');
        $data['updated_at'] = date('Y-m-d H:i:s');
        return $this->db->insert($this->table, $data);
    }

    /**
     * Update category
     */
    public function update($id, $data) {
        $data['updated_at'] = date('Y-m-d H:i:s');
        $this->db->where('id', $id);
        return $this->db->update($this->table, $data);
    }

    /**
     * Delete category (articles will have category_id set to null via foreign key)
     */
    public function delete($id) {
        $this->db->where('id', $id);
        return $this->db->delete($this->table);
    }

    /**
     * Count articles linked to category
     */
    public function count_articles($category_id) {
        $this->db->where('category_id', $category_id);
        return $this->db->count_all_results('articles');
    }
}

