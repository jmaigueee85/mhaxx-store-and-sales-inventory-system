<?php

namespace App\Controllers;

class Dashboard extends BaseController
{
    public function index()
    {
        $productModel = new \App\Models\ProductModel();
        $categoryModel = new \App\Models\CategoryModel();
        $saleModel = new \App\Models\SaleModel();

        $today = date('Y-m-d');
        $thisMonth = date('Y-m');

        $totalRevenue = $saleModel->selectSum('total_amount')->first()['total_amount'] ?? 0;
        $todaySales = $saleModel->where('DATE(created_at)', $today)->countAllResults();
        $todayRevenue = $saleModel->selectSum('total_amount')->where('DATE(created_at)', $today)->first()['total_amount'] ?? 0;
        $monthSales = $saleModel->where('DATE_FORMAT(created_at, "%Y-%m")', $thisMonth)->countAllResults();
        $monthRevenue = $saleModel->selectSum('total_amount')->where('DATE_FORMAT(created_at, "%Y-%m")', $thisMonth)->first()['total_amount'] ?? 0;

        $last7DaysLabels = [];
        $last7DaysData = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = date('Y-m-d', strtotime("-$i days"));
            $last7DaysLabels[] = date('D', strtotime($date));
            $dayRevenue = $saleModel->selectSum('total_amount')->where('DATE(created_at)', $date)->first()['total_amount'] ?? 0;
            $last7DaysData[] = (float)$dayRevenue;
        }

        $data = [
            'total_products' => $productModel->countAll(),
            'total_categories' => $categoryModel->countAll(),
            'total_sales' => $saleModel->countAll(),
            'total_revenue' => $totalRevenue,
            'today_sales' => $todaySales,
            'today_revenue' => $todayRevenue,
            'month_sales' => $monthSales,
            'month_revenue' => $monthRevenue,
            'last7DaysLabels' => $last7DaysLabels,
            'last7DaysData' => $last7DaysData,
            'recent_sales' => $saleModel->orderBy('created_at', 'DESC')->limit(5)->findAll()
        ];

        return view('dashboard/index', $data);
    }
}
