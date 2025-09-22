<?php 
namespace App\Models;

{
    class Session extends \Illuminate\Database\Eloquent\Model
    {
        protected $table = 'sessions';
        public $timestamps = false;
        public static function boot()
        {
            parent::boot();
        }
    }

}
