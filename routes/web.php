<?php

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

Route::middleware('auth')->group(function () {
    
    // Dashboard
    Route::get('/dashboard', 'DashboardController@index')->name('dashboard');
    
    // Products
    Route::resource('products', 'ProductController');
    Route::get('/products/low-stock', 'ProductController@lowStock')->name('products.low-stock');
    Route::post('/products/bulk-import', 'ProductController@bulkImport')->name('products.bulk-import');
    
    // Transactions
    Route::resource('transactions', 'TransactionController');
    Route::get('/transactions/{transaction}/pdf', 'TransactionController@exportPdf')->name('transactions.pdf');
    
    // Eclat Algorithm
    Route::prefix('algorithm/eclat')->group(function () {
        Route::get('/', 'EclatAlgorithmController@index')->name('algorithm.eclat.index');
        Route::get('/create', 'EclatAlgorithmController@create')->name('algorithm.eclat.create');
        Route::post('/run', 'EclatAlgorithmController@runAlgorithm')->name('algorithm.eclat.run');
        Route::get('/result/{executionId}', 'EclatAlgorithmController@result')->name('algorithm.eclat.result');
        Route::get('/itemsets/{executionId}', 'EclatAlgorithmController@showItemsets')->name('algorithm.eclat.itemsets');
        Route::get('/rules/{executionId}', 'EclatAlgorithmController@showRules')->name('algorithm.eclat.rules');
        Route::get('/export/{executionId}', 'EclatAlgorithmController@exportResults')->name('algorithm.eclat.export');
    });
    
    // Bundling Analysis
    Route::prefix('bundling')->group(function () {
        Route::get('/dashboard', 'BundlingAnalysisController@dashboard')->name('bundling.dashboard');
        Route::get('/bundles', 'BundlingAnalysisController@bundles')->name('bundling.bundles');
        Route::post('/bundles', 'BundlingAnalysisController@createBundle')->name('bundling.bundles.store');
        Route::put('/bundles/{recommendation}', 'BundlingAnalysisController@updateBundle')->name('bundling.bundles.update');
        Route::get('/analyze/{product}', 'BundlingAnalysisController@analyzeProduct')->name('bundling.analyze');
    });
    
    // Analytics
    Route::get('/analytics', 'AnalyticsController@index')->name('analytics.index');
    Route::get('/analytics/export', 'AnalyticsController@export')->name('analytics.export');
    
    // Reports
    Route::get('/reports', 'ReportController@index')->name('reports.index');
    Route::get('/reports/bundling', 'ReportController@bundlingReport')->name('reports.bundling');
    Route::get('/reports/algorithm', 'ReportController@algorithmReport')->name('reports.algorithm');
    Route::get('/reports/sales', 'ReportController@salesReport')->name('reports.sales');
});
