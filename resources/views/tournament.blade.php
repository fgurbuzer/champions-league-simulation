@extends('layouts.app')

@section('content')


    <tournament-item :fixture="{{json_encode($fixture)}}"></tournament-item>



@endsection

