<?php

use think\facade\Route;
Route::group("",function (){
    Route::rule(':version/:controller/:action', ':version.:controller/:action');
});