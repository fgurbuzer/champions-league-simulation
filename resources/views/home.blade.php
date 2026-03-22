@extends('layouts.app')

@section('content')

<main-page-item :teams="{{json_encode($teams)}}"
                :tournamentadd="{{json_encode($tournamentadd)}}"
                :tournament="{{json_encode($tournament)}}"
                ></main-page-item>



@endsection

