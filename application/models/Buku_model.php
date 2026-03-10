<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Buku_model extends CI_Model {

    private $table = 'buku';

    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Get total count of books, optionally filtered by search keyword
     */
    public function count_all($keyword = '')
    {
        if (!empty($keyword)) {
            $this->db->group_start();
            $this->db->like('judul', $keyword);
            $this->db->or_like('pengarang', $keyword);
            $this->db->or_like('penerbit', $keyword);
            $this->db->or_like('isbn', $keyword);
            $this->db->or_like('nomor_induk', $keyword);
            $this->db->group_end();
        }
        return $this->db->count_all_results($this->table);
    }

    /**
     * Get paginated books with optional search
     */
    public function get_books($limit, $offset, $keyword = '')
    {
        if (!empty($keyword)) {
            $this->db->group_start();
            $this->db->like('judul', $keyword);
            $this->db->or_like('pengarang', $keyword);
            $this->db->or_like('penerbit', $keyword);
            $this->db->or_like('isbn', $keyword);
            $this->db->or_like('nomor_induk', $keyword);
            $this->db->group_end();
        }
        $this->db->order_by('id', 'ASC');
        $this->db->limit($limit, $offset);
        return $this->db->get($this->table)->result();
    }

    /**
     * Get a single book by ID
     */
    public function get_book($id)
    {
        return $this->db->get_where($this->table, array('id' => $id))->row();
    }

    /**
     * Get distinct publishers for filter
     */
    public function get_publishers()
    {
        $this->db->distinct();
        $this->db->select('penerbit');
        $this->db->where('penerbit IS NOT NULL');
        $this->db->where('penerbit !=', '');
        $this->db->order_by('penerbit', 'ASC');
        return $this->db->get($this->table)->result();
    }

    /**
     * Get distinct years for filter
     */
    public function get_years()
    {
        $this->db->distinct();
        $this->db->select('tahun_terbit');
        $this->db->where('tahun_terbit IS NOT NULL');
        $this->db->where('tahun_terbit !=', '');
        $this->db->order_by('tahun_terbit', 'DESC');
        return $this->db->get($this->table)->result();
    }

    /**
     * Get statistics
     */
    public function get_stats()
    {
        $stats = array();
        $stats['total_buku'] = $this->db->count_all($this->table);
        
        $this->db->select_sum('eksemplar');
        $result = $this->db->get($this->table)->row();
        $stats['total_eksemplar'] = $result->eksemplar ?: 0;

        $this->db->distinct();
        $this->db->select('pengarang');
        $this->db->where('pengarang IS NOT NULL');
        $this->db->where('pengarang !=', '');
        $stats['total_pengarang'] = $this->db->count_all_results($this->table);

        $this->db->distinct();
        $this->db->select('penerbit');
        $this->db->where('penerbit IS NOT NULL');
        $this->db->where('penerbit !=', '');
        $stats['total_penerbit'] = $this->db->count_all_results($this->table);

        return $stats;
    }
}
