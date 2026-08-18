@extends('startbootstrap.layout')

@section('title', 'Início')
@section('subtitle', 'Página inicial')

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

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="{{ asset('js/scripts.js') }}"></script>
</body>
@endsection
