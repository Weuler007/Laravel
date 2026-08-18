@extends('startbootstrap.layout')

{{-- Define os textos usados na tag <title> dentro do layout base. --}}
@section('title', 'Início')
@section('subtitle', 'Página inicial')

{{-- Conteúdo principal renderizado dentro da seção "body" do layout. --}}
@section('body')
<body>
  {{-- Navbar reutilizável com os links principais do site. --}}
  @include('startbootstrap.components.navbar')

  {{-- Destaque principal da página inicial. --}}
  @include('startbootstrap.components.header')

  {{-- Cards de conteúdo vindos do template Start Bootstrap. --}}
  @include('startbootstrap.page-content')

  {{-- Rodapé comum do projeto. --}}
  @include('startbootstrap.components.footer')

  {{-- Bootstrap controla o menu responsivo e outros componentes interativos. --}}
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>

  {{-- Script local do template, carregado pela pasta public/js. --}}
  <script src="{{ asset('js/scripts.js') }}"></script>
</body>
@endsection
