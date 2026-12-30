@extends('layouts.app')

@section('content')

@if($errors->any())
	<ul>
<div class="alert alert-danger">
@foreach($errors->all() as $error)
 {{ $error }}<br>
@endforeach
</div>
 </ul>
@endif

<style>
.form-group
{
font-family:Vazir;
font-size:20px;
color:gray;
}
</style>

<div class="form-group">
<br>
<h3>ثبت پست</h3>
{!! Form::open(['method'=>'post','action'=>'PostsController@store','files'=>true])!!}
{!! Form::label('title','عنوان:')!!}
{!! Form::text('title',null,['class'=>'form-control'])!!}
</div>
<div class="form-group">
{!! Form::label('description','توضیحات:')!!}
{!! Form::textarea('description',null,['class'=>'form-control'])!!}
</div>
<br>
<div class="form-group">
{!! Form::label('file','تصویر:')!!}
{!! Form::file('file',['class'=>'form-control'])!!}
</div>
<br>
<div class="form-group">
{!! Form::submit('ذخیره',['class'=>'btn btn-primary'])!!}
</div>
 {!! Form::close() !!}

	 {{--<form method="post" action="/posts">
@csrf
<input type="text" name="title" placeholder="عنوان شما ...">
<br />
<textarea type="text" name="description" placeholder="توضیحات شما ..."></textarea>
<br />
<button type="submit" name="submit">ذخیره</button>
</form> 
	 --}}

@endsection