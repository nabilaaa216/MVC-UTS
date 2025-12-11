<?php
require_once 'app/models/DetailPenjualan.php';
require_once 'app/models/Produk.php';
require_once 'app/models/Penjualan.php';

class DetailPenjualanController {

   public function detailPenjualan() 
   {
        if (empty($_GET['id_penjualan'])) {
            echo "<script>alert('ID Penjualan tidak ada. Buka detail harus lewat tombol Detail atau setelah simpan penjualan.'); window.location='index.php?action=penjualan';</script>";
            exit;
        }

        $id_penjualan = $_GET['id_penjualan'];

        $detailModel = new DetailPenjualan();
        $dataDetail = $detailModel->getByPenjualan($id_penjualan);
        $total = $detailModel->hitungTotal($id_penjualan);

        $penjualanModel = new Penjualan();
        $penjualan = $penjualanModel->getById($id_penjualan);

        if (!$penjualan) {
            echo "<script>alert('Data penjualan tidak ditemukan.'); window.location='index.php?action=penjualan';</script>";
            exit;
        }

        require 'app/views/DetailPenjualan_views.php';
 }


    public function tambahDetail() 
    {
        $id_penjualan = $_GET['id_penjualan'];

        $produkModel = new Produk();
        $listProduk = $produkModel->getProdukForKasir();

        require 'app/views/DetailPenjualan_tambah.php';
    }

    public function simpanDetail() 
    {
        $id_detail    = $_POST['id_detail'];
        $id_penjualan = $_POST['id_penjualan'];
        $id_produk    = $_POST['id_produk'];
        $qty          = (int)$_POST['qty'];

        // harga ambil dari DB biar gak bisa dimanipulasi
        $produkModel = new Produk();
        $produk = $produkModel->getProdukById($id_produk);
        if (!$produk) {
            echo "<script>alert('Produk tidak ditemukan'); history.back();</script>";
            exit;
        }
        $harga_satuan = (float)$produk['harga_satuan'];

        $detailModel = new DetailPenjualan();
        try {
            $detailModel->insertDetailKurangiStok($id_detail, $id_penjualan, $id_produk, $qty, $harga_satuan);

            // update total di penjualan
            $total = $detailModel->hitungTotal($id_penjualan);
            $penjualanModel = new Penjualan();
            $penjualanModel->updateTotal($id_penjualan, $total);

            header("Location: index.php?action=detail_penjualan&id_penjualan=$id_penjualan");
            exit;

        } catch (Throwable $e) {
            echo "<script>alert('Gagal: ".$e->getMessage()."'); history.back();</script>";
            exit;
        }
    }

    public function updateQty() 
    {
        $id_detail = $_POST['id_detail'];
        $id_penjualan = $_POST['id_penjualan'];
        $qty_baru = (int)$_POST['qty'];

        $detailModel = new DetailPenjualan();
        try {
            $detailModel->updateQtySesuaikanStok($id_detail, $qty_baru);

            $total = $detailModel->hitungTotal($id_penjualan);
            $penjualanModel = new Penjualan();
            $penjualanModel->updateTotal($id_penjualan, $total);

            header("Location: index.php?action=detail_penjualan&id_penjualan=$id_penjualan");
            exit;

        } catch (Throwable $e) {
            echo "<script>alert('Gagal: ".$e->getMessage()."'); history.back();</script>";
            exit;
        }
    }

    public function hapusDetail() 
    {
        $id_detail = $_GET['id_detail'];
        $id_penjualan = $_GET['id_penjualan'];

        $detailModel = new DetailPenjualan();
        try {
            $detailModel->hapusDetailKembalikanStok($id_detail);

            $total = $detailModel->hitungTotal($id_penjualan);
            $penjualanModel = new Penjualan();
            $penjualanModel->updateTotal($id_penjualan, $total);

            header("Location: index.php?action=detail_penjualan&id_penjualan=$id_penjualan");
            exit;

        } catch (Throwable $e) {
            echo "<script>alert('Gagal: ".$e->getMessage()."'); history.back();</script>";
            exit;
        }
    }
}
