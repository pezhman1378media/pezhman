@extends('layouts.app')

@section('content')
<h3>ویرایش فرم</h3>

<style>
.form-group
{
font-family:Vazir;
font-size:20px;
color:gray;
}
</style>

{{--@if(Auth::user()->can('update',$post));--}}
@can('update',$post)
{!! Form::model($post,['method'=>'patch','action'=>['PostsController@update',$post->id]])!!}
<div class="form-group">
{!! Form::label('title','عنوان:')!!}
{!! Form::text('title',$post->title,['class'=>'form-control'])!!}
</div>
<div class="form-group">
{!! Form::label('description','توضیحات:')!!}
{!! Form::textarea('description',$post->content,['class'=>'form-control'])!!}
</div>
<br>
<div class="form-group">
{!! Form::submit('بروزرسانی',['class'=>'btn btn-primary'])!!}
</div>
 {!! Form::close() !!}
<br>
{!! Form::model($post,['method'=>'delete','action'=>['PostsController@destroy',$post->id]])!!}
<div class="form-group">
{!! Form::submit('حذف',['class'=>'btn btn-danger'])!!}
</div>
{!! Form::close() !!}

@endcan
	{{--@endif--}}
	{{--<form method="post" action="/posts/{{$post->id}}">
@csrf
<input type="hidden" name="_method" value="patch">
<input type="text" name="title" placeholder="عنوان شما ..." value="{{$post->title}}">
<br />
<textarea type="text" name="description" placeholder="توضیحات شما ...">{{$post->content}}</textarea>
<br />
<button type="submit" name="submit">بروزرسانی</button>
	</form>--}}

{{--<form method="post" action="/posts/{{$post->id}}">
@csrf
<input type="hidden" name="_method" value="delete">
<button type="submit" name="submit">حذف</button>
</form>--}}
@endsection