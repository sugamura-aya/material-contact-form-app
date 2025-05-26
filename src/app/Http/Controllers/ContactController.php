<?php

namespace App\Http\Controllers;

//use Illuminate\Http\Request;
//作成したフォームリクエストをContactControllerから呼び出し(そのため上記コメントアウト)
use App\Http\Requests\ContactRequest;
//Contact モデルを ContactController で使用するために記載
use App\Models\Contact;



class ContactController extends Controller
{
    //index.blade.php（フォーム入力ページ）を呼び出すaction
    public function index(){
            return view('index');
    }

    //送信ボタンクリック時に行われる処理を作成するため、confirm アクションを作成
    //FormRequest の呼び出しのためconfirm(Request $request)⇒ContactRequest（バリデーション用クラス）を使うことで、バリデーション処理をコントローラーから切り離しているからconfirm(ContactRequest $request)に変更
    public function confirm(ContactRequest $request)
    {
        // フォームタグから送られてきた値を取り出す処理
           $contact = $request->only(['name', 'email', 'tel', 'content']);
           //送られてきた値をviewへ受け渡す
           return view('confirm', compact('contact'));
    }

    //送信ボタンのクリック時に行われる処理を作成するため、storeアクションを作成
    //FormRequest の呼び出しのためconfirm(Request $request)からconfirm(ContactRequest $request)に変更⇒ContactRequest（バリデーション用クラス）を使うことで、バリデーション処理をコントローラーから切り離している
    public function store(ContactRequest $request)
   {
     //フォームタグから送られた値を取り出す処理
     $contact = $request->only(['name', 'email', 'tel', 'content']);
            Contact::create($contact);
            return view('thanks');
   }


}
