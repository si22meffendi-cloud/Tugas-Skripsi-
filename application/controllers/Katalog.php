<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Katalog extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Buku_model');
    }

    /**
     * Homepage - Book catalog with search and pagination
     */
    public function index()
    {
        $keyword = $this->input->get('keyword', TRUE);
        $page = (int) $this->input->get('page');
        if ($page < 1) $page = 1;

        $per_page = 12;
        $offset = ($page - 1) * $per_page;

        $total_rows = $this->Buku_model->count_all($keyword);
        $books = $this->Buku_model->get_books($per_page, $offset, $keyword);

        // Build pagination
        $total_pages = ceil($total_rows / $per_page);

        $data = array(
            'title'       => 'Katalog Buku Perpustakaan',
            'books'       => $books,
            'keyword'     => $keyword,
            'total_rows'  => $total_rows,
            'total_pages' => $total_pages,
            'current_page'=> $page,
            'per_page'    => $per_page,
        );

        $this->load->view('templates/header', $data);
        $this->load->view('katalog/index', $data);
        $this->load->view('templates/footer', $data);
    }

    /**
     * Detail page for a single book
     */
    public function detail($id = 0)
    {
        $id = (int) $id;
        $book = $this->Buku_model->get_book($id);

        if (empty($book)) {
            show_404();
        }

        $data = array(
            'title' => $book->judul . ' - Katalog Perpustakaan',
            'book'  => $book,
        );

        $this->load->view('templates/header', $data);
        $this->load->view('katalog/detail', $data);
        $this->load->view('templates/footer', $data);
    }

    /**
     * Statistics / Dashboard page
     */
    public function statistik()
    {
        $stats = $this->Buku_model->get_stats();

        $data = array(
            'title' => 'Statistik Perpustakaan',
            'stats' => $stats,
        );

        $this->load->view('templates/header', $data);
        $this->load->view('katalog/statistik', $data);
        $this->load->view('templates/footer', $data);
    }
}
