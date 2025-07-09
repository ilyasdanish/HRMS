<!-- Example single button -->
<div class="btn-group">
    <button type="button" class="btn btn-primary dropdown-toggle pe-4" data-bs-toggle="dropdown" aria-expanded="false">
        <span class="pe-2">{{ $selectedText }}</span>
    </button>
    <ul class="dropdown-menu">
        @foreach( $nav as $menu)
            <li><a class="dropdown-item my-2 {{ $menu['active'] ? 'active' : 'text-dark' }}" href="{{ $menu['link'] }}"><i class="me-1 fa fa-{{$menu['icon']}}"></i> {{ $menu['name'] }}</a></li>
        @endforeach
    </ul>
</div>
