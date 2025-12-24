<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\RolDet;

class Options extends Model
{
    use SoftDeletes;

    protected $table = 'options';
    protected $connection = 'conexion1';
    public $timestamps = true;

	protected $dateFormat = 'Y-m-d H:i:s';

	protected $primaryKey = 'id';

	protected $fillable = [
		'nombre',
		'url',
		'est_create', // STANLEY - Agregando todos los campos de permisos
		'est_read',
		'est_update',
		'est_delete',
		'est_print',
		'est_export',
		'est_comod1',
		'est_comod2',
		'est_comod3',
		'est_comod4',
		'est_comod5',
		'est_comod6',
		'est_comod7',
		'est_comod8',
		'est_comod9',
		'est_comod10',
		'user_uuid_created',
		'user_uuid_updated',
		'created_at',
		'updated_at'
	];
    
	protected $dates = ['deleted_at','created_at','updated_at'];

	protected $softDelete = true;

	public function RolDet(){
		 return $this->hasMany(RolDet::class,'option_id','id');
	}



}
