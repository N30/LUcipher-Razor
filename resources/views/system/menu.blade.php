{{--
    CREATE SOME SPACE
--}}
<table>
    @foreach ($iterable as $menu)
        <tr>
            <td>
                <h3>{{ $menu['name'] }}</h3>
            </td>
        </tr>
        <tr>
            <table>
                @foreach ($menu['routes'] as $name => $url)
                    <tr>
                        <td>
                            <a href="{{ $url }}">
                                <button type="button">
                                    {{ $name }}
                                </button>
                            </a>
                        </td>
                    </tr>
                @endforeach

            </table>
        </tr>
    @endforeach
</table>
