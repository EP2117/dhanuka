<?php

namespace App\Http\Controllers;

use DB;
use Session;
use App\User;
use App\ActivityLog;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;

class ActivityLogController extends Controller
{
    public function getActivityLogs(Request $request)
    {
        ini_set('memory_limit','-1');
        ini_set('max_execution_time', 240);
        //$login_year = Session::get('loginYear');
        //dd(DB::connection()->getDatabaseName());

        $data = DB::table("activity_logs")

                    ->select(DB::raw("activity_logs.id,activity_logs.action,activity_logs.description,activity_logs.created_at,users.name as user_name"))

                    ->leftjoin('users', 'users.id', '=', 'activity_logs.user_id');

        if ($request->from_date != '' && $request->to_date != '') {
            //$data->whereBetween('activity_logs.created_at', array($request->from_date, $request->to_date));
            $data->whereDate('activity_logs.created_at', '>=', $request->from_date)
                 ->whereDate('activity_logs.created_at', '<=', $request->to_date);
        } else if ($request->from_date != '') {
            $data->whereDate('activity_logs.created_at', '>=', $request->from_date);
        } else if ($request->to_date != '') {
            $data->whereDate('activity_logs.created_at', '<=', $request->to_date);
        } else {
        }

        if ($request->user_id != "") {
            $data->where('activity_logs.user_id', $request->user_id);
        }

        if ($request->user_action != "") {
            $data->where('activity_logs.action', $request->user_action);
        }

        if ($request->sub_module != "") {
            if($request->sub_module == 'Receipt') {
                //for spelling mistake before
                $sub_module = 'Recepit';
            } else {
                $sub_module = $request->sub_module;
            }
            //$data->where('activity_logs.subject_type', 'App\\'.$sub_module);
            $data->where('activity_logs.subject_type', $sub_module);
        }

        $data = $data->orderBy('id', 'DESC')->paginate(10);

        return response(compact('data'), 200);

    }


    function mapIdToName($field, $value)
    {
        if (!$value) return null;

        switch ($field) {

            case 'branch_to':
            case 'branch_id':
                return DB::table('branches')->where('id', $value)->value('branch_name');

            case 'uom_id':
                return DB::table('uoms')->where('id', $value)->value('uom_name');

            case 'product_id':
                return DB::table('products')->where('id', $value)->value('product_name');

            case 'customer_id':
                return DB::table('customers')->where('id', $value)->value('cus_name');

            case 'customer_type_id':
                return DB::table('customer_types')->where('id', $value)->value('customer_type_name');

            case 'warehouse_id':
                return DB::table('warehouses')->where('id', $value)->value('warehouse_name');

            case 'uom_id':
                return DB::table('uoms')->where('id', $value)->value('uom_name');

            case 'office_sale_man_id':
            case 'sale_man_id':
                return DB::table('sale_men')->where('id', $value)->value('sale_man');

            case 'sale_id':
                return DB::table('sales')->where('id', $value)->value('invoice_no');

            case 'credit_id':
            case 'debit_id':
                return DB::table('sub_accounts')->where('id', $value)->value('sub_account_name');


            default:
                return $value;
        }
    }


    public function getDetails($id)
    {
        $log = ActivityLog::find($id);

        $old = $log->old_values ?? [];
        $new = $log->new_values ?? [];

        //diff for display
        $diff = [
            'attributes' => [],
            'relations' => []
        ];

        //Compare ATTRIBUTES (only changed)
        $oldAttr = $old['attributes'] ?? [];
        $newAttr = $new['attributes'] ?? [];

        foreach ($newAttr as $key => $newValue) {
            $oldValue = $oldAttr[$key] ?? null;

            if ($oldValue !== $newValue) {

                $oldValue = $this->mapIdToName($key, $oldValue);
                $newValue = $this->mapIdToName($key, $newValue);

                $diff['attributes'][$key] = [
                    'old' => $oldValue,
                    'new' => $newValue
                ];
            }
        }

        //Compare RELATIONS (pivot / arrays)
        $oldRel = $old['relations'] ?? [];
        $newRel = $new['relations'] ?? [];
        if(count($newRel) > 0) {
            foreach ($newRel as $relation => $newItems) {
                $oldItems = $oldRel[$relation] ?? [];

                foreach ($newItems as $key => $newRow) {
                    $oldRow = $oldItems[$key] ?? null;

                    if (!$oldRow) {
                        $diff['relations'][$relation][$key] = [
                            'type' => 'added',
                            'new' => $newRow
                        ];
                        continue;
                    }

                    $rowDiff = array_diff_assoc($newRow, $oldRow);

                    if ($rowDiff) {
                        $diff['relations'][$relation][$key] = [
                            'type' => 'updated',
                            'old' => array_intersect_key($oldRow, $rowDiff),
                            'new' => $rowDiff
                        ];
                    }
                }
                foreach ($oldItems as $key => $oldRow) {
                    if (!isset($newItems[$key]) || empty($newItems)) {
                        $diff['relations'][$relation][$key] = [
                            'type' => 'removed',
                            'old' => $oldRow
                        ];
                    }
                }
            }
        } else {

            foreach ($oldRel as $relation => $oldItems) {
                foreach ($oldItems as $key => $oldRow) {
                    $diff['relations'][$relation][$key] = [
                        'type' => 'removed',
                        'old' => $oldRow
                    ];
                }
            }
        }

        //display
        $detail = '';

        foreach($diff['attributes'] as $field => $change) {

            $detail .= '<div><b>'.$field.':</b> '.$change['old']. ' => ' . '<font class="text-primary">'.$change['new'].'</font></div>';
        }

        foreach($diff['relations'] as $relation => $items) {

            $detail .= '<br /><h6><b>'.ucfirst($relation).'</b></h6>';

            foreach($items as $key => $change) {
               //key format for product (product name + _rid_ + relation table id)
               $key = explode('_rid_', $key);
               $detail .= '<div><font class="text-primary"><strong>'.$key[0].'</strong> </font> ('.$change['type'].') </div>';
               if($change['type']=='updated') {
                    foreach($change['new'] as $k => $nv) {

                        $ov = $this->mapIdToName($k, $change['old'][$k]);
                        $nv = $this->mapIdToName($k, $nv);

                        //$ov = $change['old'][$k];
                        $detail .= '<div>&nbsp;&nbsp;<b>'.$k.':</b> '.$ov. ' => ' . '<font class="text-primary">'.$nv.'</font></div>';
                    }                    
               }
            }
        }

        $description = $log->description;

        return response(compact('description','detail'));
    }
}