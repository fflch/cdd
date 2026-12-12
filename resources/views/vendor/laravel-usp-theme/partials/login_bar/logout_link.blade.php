{{-- Substitui o partial do tema, que dependia de JavaScript inline e de URL
     relativa. Usa um botão nativo de formulário e uma URL absoluta de caminho,
     funcionando mesmo em páginas internas ou com CSP restritivo. --}}
@php($logoutAction = route('logout', [], false))

@if (($logout_method ?? 'POST') === 'POST')
    <form action="{{ $logoutAction }}" method="POST" class="form-inline" style="display:inline-block">
        @csrf
        <button type="submit" class="login_logout_link" style="font-family: inherit;">
            <i class="fas fa-sign-out-alt" aria-hidden="true"></i> Sair
        </button>
    </form>
@else
    <a class="login_logout_link" href="{{ $logoutAction }}">
        <i class="fas fa-sign-out-alt" aria-hidden="true"></i> Sair
    </a>
@endif
