<?php

namespace App\Http\Controllers;

use App\AccountHead;
use App\FinancialType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Services\ActivityBulkLogger;
use App\Helper\ActivityDiffHelper;

class AccountHeadController extends Controller
{
    public function getAll(Request $request){
        $account_head=AccountHead::orderBy('id','desc');
        if($request->name!=null){
            $account_head->where('name', 'LIKE', '%'.$request->name.'%');
        }
        if($request->financial_type1_id!=null){
            $account_head->where('financial_type1_id',$request->financial_type1_id);
        }
        if($request->financial_type1_id!=null){
            $account_head->where('financial_type1_id',$request->financial_type1_id);
        }
        $account_head=$account_head->paginate(30);
        return response(compact('account_head'));
    }
   
    public function getFinancialType($type){
        if($type==1){
            $financial_type=FinancialType::where('type','type1')->get();
        }else{
            $financial_type=FinancialType::where('type','type2')->get();
        }
        return compact('financial_type');
    }
    public function store(Request  $request){
        $obj =  AccountHead::create([
                    'name'=>$request->name,
                    'financial_type1_id'=>$request->financial_type1,
                    'financial_type2_id'=>$request->financial_type2,
                    'created_by'=>Auth::user()->id,
                ]);

        ActivityBulkLogger::add(
            'created',
            'AccountHead',
            $obj->id,
            Auth::user()->id,
            NULL,
            NULL,
            //$user->toArray(),
            'New account head, '.$obj->name.', is created.'
        );
    }
    public function edit($id){
        $account_head=AccountHead::find($id);
        return compact('account_head');
    }
    public function update($id,Request $request){
        /*AccountHead::whereId($id)->update([
            'name'=>$request->name,
            'financial_type1_id'=>$request->financial_type1,
            'financial_type2_id'=>$request->financial_type2,
            'updated_by'=>Auth::user()->id,
        ]);
        return response()->json([
            'status'=>'success'
        ]);*/

        $obj = AccountHead::find($id);
        $original = $obj->getOriginal();
        $obj->update([
                        'name'=>$request->name,
                        'financial_type1_id'=>$request->financial_type1,
                        'financial_type2_id'=>$request->financial_type2,
                        'updated_by'=>Auth::user()->id,
                    ]);

        $builder = (new ActivityDiffHelper())
                    ->attributes($obj,$original);

        $log = $builder->build();
        if(!empty($log['new']) || !empty($log['old'])) {
            ActivityBulkLogger::add(
                'updated',
                'AccountHead',
                $obj->id,
                auth()->id(),
                $log['old'],
                $log['new'],
                'Account Head is updated.'
            );
        }

        return response()->json([
            'status'=>'success'
        ]);
    }
    public function ChangeStatus($id, $status)
    {
        $active = $status == "active" ? '1' : '0';
        $account_head = AccountHead::find($id);
        $account_head->update(['is_active'=>$active]);
        ActivityBulkLogger::add(
            'status_changed',
            'AccountHead',
            $id,
            Auth::user()->id,
            NULL,
            NULL,
            'Account Head, '.$account_head->name.', is changed to '.$status.'.'
        );
        return response(compact('account_head'), 200);
    }
    public function destroy($id){
        $obj = AccountHead::find($id);
        $name = $obj->name;
        $obj->delete();
        ActivityBulkLogger::add(
            'deleted',
            'AccountHead',
            $id,
            Auth::user()->id,
            NULL,
            NULL,
            'Account Head, '.$name.', is deleted.'
        );
        return response(['message' => 'delete successful']);

    }
}
