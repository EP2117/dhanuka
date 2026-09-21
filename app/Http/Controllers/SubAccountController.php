<?php

namespace App\Http\Controllers;

use App\AccountHead;
use App\AccountType;
use App\SubAccount;
use App\AccountGroup;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Services\ActivityBulkLogger;
use App\Helper\ActivityDiffHelper;

class SubAccountController extends Controller
{
    public function getAll(Request $request){
//        dd($request->all());
        $sub_account=SubAccount::with('account_group')->orderBy('sub_account_name','asc');
//        $sub_account=SubAccount::paginate(1);
        if($request->sub_account_name!=''){
            $sub_account->where('sub_account_name', 'LIKE', '%'.$request->sub_account_name.'%');

        }if($request->account_head!=''){
            $sub_account->where('account_head_id',$request->account_head);
        }if($request->account_type!=''){
            $sub_account->where('account_type_id',$request->account_type);
        }if($request->account_group!=''){
            $sub_account->where('account_group_id',$request->account_group);
        }
        $sub_account=$sub_account->paginate(30);
        return response(compact('sub_account'),200);
    }
    public function getAccountType(){
        $account_type=AccountType::orderBy('name','asc')->get();
        return compact('account_type');
    }
    public function getAccountHead(){
        $account_head=AccountHead::orderBy('name','asc')->get();
        return compact('account_head');
    }
    public function getAllSubAccount(){
        $sub_account=SubAccount::orderBy('sub_account_name','asc')->get();
        return compact('sub_account');
    }
    public function getAllActiveSubAccount(){
        $sub_account=SubAccount::orderBy('sub_account_name','asc')->where('is_active',1)->get();
        return compact('sub_account');
    }
    public function getSubAccountByAccountHead($id){
        $sub_account=SubAccount::where('account_head_id',$id)->get();
        return response()->json($sub_account);
    }
    public function store(Request  $request){
        $obj =  SubAccount::create([
                    'sub_account_name'=>$request->sub_account_name,
                    'account_group_id'=>$request->account_group,
                    'account_head_id'=>$request->account_head,
                    'account_type_id'=>$request->account_type,
                    'created_by'=>Auth::user()->id,
                ]);

        ActivityBulkLogger::add(
            'created',
            'SubAccount',
            $obj->id,
            Auth::user()->id,
            NULL,
            NULL,
            //$user->toArray(),
            'New sub-account, '.$obj->sub_account_name.', is created.'
        );
        return response()->json(['status'=>'success']);
    }
    public function edit($id){
        $sub_account=SubAccount::find($id);
        return compact('sub_account');
    }
    public function update($id,Request  $request){
        $obj = SubAccount::find($id);
        $original = $obj->getOriginal();
        $obj->update([
            'sub_account_name'=>$request->sub_account_name,
            'account_group_id'=>$request->account_group,
            'account_head_id'=>$request->account_head,
            'account_type_id'=>$request->account_type,
            'updated_by'=>Auth::user()->id,
        ]);

        $builder = (new ActivityDiffHelper())
                    ->attributes($obj,$original);

        $log = $builder->build();
        if(!empty($log['new']) || !empty($log['old'])) {
            ActivityBulkLogger::add(
                'updated',
                'SubAccount',
                $obj->id,
                auth()->id(),
                $log['old'],
                $log['new'],
                'sub-account is updated.'
            );
        }
        return response()->json(['status'=>'success']);

    }
    public function ChangeStatus($id, $status)
    {
        $active = $status == "active" ? '1' : '0';
        $sub_account= SubAccount::find($id);
        $sub_account->update(['is_active'=>$active]);
        ActivityBulkLogger::add(
            'status_changed',
            'SubAccount',
            $id,
            Auth::user()->id,
            NULL,
            NULL,
            'Sub-account, '.$sub_account->sub_account_name.', is changed to '.$status.'.'
        );
        return response(compact('sub_account'), 200);
    }
    public function destroy($id){
        $obj = SubAccount::find($id);
        $name = $obj->sub_account_name;
        ActivityBulkLogger::add(
            'deleted',
            'SubAccount',
            $id,
            Auth::user()->id,
            NULL,
            NULL,
            'Sub-account, '.$name.', is deleted.'
        );
        $obj->delete();
    }
    public function getSubAccount($type){
        if($type==="debit"){
//            dd('debit');
            $sub_account=SubAccount::wherehas('account_type',function ($q){
                $q->where('name','Cash & Bank');
            })->get();
//            dd($sub_account);
        }
        if($type==="credit"){
            $sub_account=SubAccount::wherehas('account_type',function ($q){
                $q->where('name','!=','Cash & Bank');
            })->get();
//            dd($sub_account);
        }
//        dd($sub_account);
        return compact('sub_account');
    }

    public function getAccountGroup(){
        $account_group=AccountGroup::orderBy('id','asc')->where('is_active',1)->get();
        return compact('account_group');
    }

    public function getByAccountGroup($id){
        $sub_accounts=SubAccount::where('account_group_id',$id)->where('is_active',1)->orderBy('sub_account_name','asc')->get();
        return compact('sub_accounts');
    }
}
