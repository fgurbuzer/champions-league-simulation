@extends('layouts.app')

@section('content')


    <simulate-item
        :fixture="{{json_encode($fixture)}}"
        :table="{{json_encode($table)}}"
        :probabilities="{{json_encode($probabilities)}}"></simulate-item>



@endsection

