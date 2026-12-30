<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Rules\Uppercase;
class CreatePostRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'title'=> ['required','max:50'],
            'description'=>'required',
			'file'=>['required','max:1000','mimes:jpeg,jpg,png']
        ];
    }
	public function messages(){
		return [
         'title.required'=>'عنوان مطلب خود را وارد کنید',
	     'title.max'=>'تعداد کاراکتر بیش از 2 کاراکتر باشد',
	     'description.required'=>'توضیحات مطلب خود را وارد کنید',	
	     'file.required'=>'لطفا تصویر اصلی مطلب را انتخاب کنید',	
	     'file.max'=>'لطفا فایل عکس خود را به 1 مگابایت کاهش بدهید',	
	     'file.mimes'=>'پسوند فایل خود را درست انتخاب کنید مانند : jpg,png,jpeg'	
];		 
	}
}
