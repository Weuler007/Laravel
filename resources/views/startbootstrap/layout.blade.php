<!DOCTYPE html>
<html lang="pt-br">

<head>
    {{-- Metadados básicos para codificação correta e layout responsivo. --}}
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />

    {{-- Valores padrão que podem ser sobrescritos por cada página com @section. --}}
    <meta name="description" content="@yield('description', 'Projeto Laravel com template Start Bootstrap')" />
    <meta name="author" content="@yield('author', 'Projeto Deploy')" />
    <title>@yield('title', 'Projeto novo') - @yield('subtitle', 'Revisão')</title>

    {{-- Assets compartilhados por todas as páginas que usam este layout. --}}
    <link rel="icon" type="image/x-icon" href="{{ asset('assets/favicon.ico') }}" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet" />
    <link href="{{ asset('css/styles.css') }}" rel="stylesheet" />

    {{-- Espaço para scripts ou estilos específicos de uma página. --}}
    @section('headscripts')
    @show
</head>

{{-- Cada view decide o conteúdo principal dentro desta seção body. --}}
@section('body')
@show

{{-- Scripts carregados no final para não bloquear a renderização inicial. --}}
@section('footerscripts')
@show

</html>
