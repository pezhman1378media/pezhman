@extends('layouts.app')

@section('content')
<div dir="rtl">
   <h1>به صفحه ویو خوش آمدید</h1>
   <h3>آی دی این پست برابر است با : {{$id}}</h3>
   <h3> نام این پست برابر است با : {{$name}}</h3>
   <h3> رمز این پست برابر است با : {{$password}}</h3>
</div>

@endsection

@section('footer')
<p>بعدا در این قسمت فوتر قرار میگیرد</p>
@endsection()