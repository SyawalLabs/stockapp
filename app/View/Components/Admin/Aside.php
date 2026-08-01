<?php

namespace App\View\Components\Admin;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Aside extends Component
{
    /**
     * Create a new component instance.
     */
    public $routes;

    public function __construct()
    {
        $this->routes = [
            // Single Data
            [
                "label"        => "Dashboard",
                "icon"         => "fas fa-laptop",
                "route_name"   => "dashboard",
                "route_active" => "dashboard",
            ],

            [
                "label"        => "Data Petugas",
                "icon"         => "fas fa-user-friends",
                "route_name"   => "users.index",
                "route_active" => "users.*",
            ],

            // Master Data
            [
                "type"  => "header",
                "label" => "MASTER DATA",
            ],

            [
                "label"        => "Kategori",
                "icon"         => "fas fa-tags",
                "route_name"   => "master-data.kategori.index",
                "route_active" => "master-data.kategori.*",
            ],

            [
                "label"        => "Barang",
                "icon"         => "fas fa-box-open",
                "route_name"   => "master-data.product.index",
                "route_active" => "master-data.product.*",
            ],

            // Transaksi
            [
                "label"        => "Barang Masuk",
                "icon"         => "fas fa-dolly",
                "route_name"   => "penerimaan-barang.index",
                "route_active" => "penerimaan-barang.*",
            ],

            [
                "label"        => "Barang Keluar",
                "icon"         => "fas fa-shipping-fast",
                "route_name"   => "pengeluaran-barang.index",
                "route_active" => "pengeluaran-barang.*",
            ],

            // Laporan
            [
                "type"  => "header",
                "label" => "LAPORAN",
            ],

            [
                "label"        => "Barang Masuk",
                "icon"         => "fas fa-file-import",
                "route_name"   => "laporan.penerimaan-barang.laporan",
                "route_active" => "laporan.penerimaan-barang.*",
            ],

            [
                "label"        => "Barang Keluar",
                "icon"         => "fas fa-file-export",
                "route_name"   => "laporan.pengeluaran-barang.laporan",
                "route_active" => "laporan.pengeluaran-barang.*",
            ],
        ];
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.admin.aside');
    }
}

