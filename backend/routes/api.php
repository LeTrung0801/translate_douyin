<?php

use Illuminate\Support\Facades\Route;

Route::group([
    'middleware' => 'api',
    'namespace' => 'API',
], function ($router): void {
    Route::group([
        'prefix' => 'live',
    ], function (): void {
        Route::post('start', 'LiveSessionController@start')->name('api-live-start');
        Route::post('audio', 'LiveSessionController@audio')->name('api-live-audio');
        Route::post('stop', 'LiveSessionController@stop')->name('api-live-stop');
        Route::get('transcripts', 'LiveSessionController@transcripts')->name('api-live-transcripts');
    });

    Route::group([
        'prefix' => 'vocabulary',
    ], function (): void {
        Route::get('list', 'VocabularyController@list')->name('api-vocabulary-list');
        Route::get('detail', 'VocabularyController@detail')->name('api-vocabulary-detail');
        Route::post('store', 'VocabularyController@store')->name('api-vocabulary-store');
    });

    Route::group([
        'prefix' => 'flashcard',
    ], function (): void {
        Route::get('list', 'FlashcardController@list')->name('api-flashcard-list');
        Route::post('store', 'FlashcardController@store')->name('api-flashcard-store');
    });
});
