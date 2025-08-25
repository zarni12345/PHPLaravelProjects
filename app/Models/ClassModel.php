<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Request;


class ClassModel extends Model
{
    use HasFactory;
    protected $table='class';
    static public function getSingle($id)
    {
        return ClassModel::find($id);
    }
    static public function getRecord($user_id,$user_type)
    {
        $return = self::select('*');
            if(!empty(Request::get('id')))
            {
                $return = $return->where('id', '=', Request::get('id'));
            }
           
            if(!empty(Request::get('name')))
            {
                $return = $return->where('name', 'like', '%'.Request::get('name').'%');
            }
           
            if(!empty(Request::get('status')))
            {
                $status=Request::get('status');
                if($status==100)
                {
                    $status=0;
                }
                $return = $return->where('status', '=', $status);
            }

        $return = $return->where('is_delete', '=', 0)
                ->orderBy('id', 'desc')
                ->paginate(20);
        return $return;
    }
}
