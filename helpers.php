<?php
use Illuminate\Support\Facades\Storage;

if(!function_exists('getProfileImage')) {
    function getProfileImage($name)
    {
        return "https://api.dicebear.com/9.x/adventurer-neutral/svg?seed={$name}";
    }
}

if (!function_exists('breadcrump')) {
    function breadcrump() {
        $url = request()->url();
        $path = str($url)->explode('/admin/');
        if (isset($path[1])) {
            echo str()->headline(str_replace('/', ' ', $path[1]));
        } else {
            echo 'Dashboard';
        }
    }
}

if (!function_exists('general_status')) {
    function general_status($status, $route = "#")
    {
        if ($status === 'inactive' || $status === false || $status === 0) {
            echo '<span class="badge bg-warning">Inactive</span>';
        } elseif ($status === 'active' || $status === true || $status === 1) {
            echo '<span class="badge bg-success">Active</span>';
        } else {
            echo '<span class="badge bg-secondary">Unknown</span>';
        }
    }
}

if (!function_exists('stock_status')) {
    function stock_status($status, $route = "#")
    {
        if ($status === 'out_of_stock' || $status === false || $status === 0) {
            echo '<span class="badge bg-danger">Out of Stock</span>';
        } elseif ($status === 'in_stock' || $status === true || $status === 1) {
            echo '<span class="badge bg-success">In Stock</span>';
        } else {
            echo '<span class="badge bg-secondary">Unknown</span>';
        }
    }
}

if(!function_exists('title_image')){
    function title_image ($src){

        if($src){
            return asset('storage/'.$src);
        } else{
            return asset('frontend/images/placeholder.png');
        }
    }
}

if(!function_exists('format_price')) {
    function format_price($price, $currency = '$')
    {
        if (is_numeric($price)) {
            return $currency . number_format($price, 2);
        }
        return $currency . '0.00';
    }
}

if(!function_exists('get_category_badge')) {
    function get_category_badge($category)
    {
        if ($category && $category->status === 'active') {
            return '<span class="badge bg-success">Active</span>';
        } elseif ($category && $category->status === 'inactive') {
            return '<span class="badge bg-warning">Inactive</span>';
        }
        return '<span class="badge bg-secondary">Unknown</span>';
    }
}

if(!function_exists('get_product_badge')) {
    function get_product_badge($product)
    {
        if ($product && $product->status === 'active') {
            return '<span class="badge bg-success">Active</span>';
        } elseif ($product && $product->status === 'inactive') {
            return '<span class="badge bg-warning">Inactive</span>';
        }
        return '<span class="badge bg-secondary">Unknown</span>';
    }
}


