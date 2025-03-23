<table>
    @foreach ($iterable as $menu) 
        <flux:navlist variant="outline">
            <flux:navlist.group heading="{{ ucfirst( __(config('lu_model_lang_prefix').strtolower($menu['name'])) ) }}" class="grid">
                @foreach ($menu['routes'] as $name => $route)
                     
                    <flux:navlist.item icon="home" :href="$route['url']" :current="request()->routeIs('lu::web.resources') && request()->route('model')==$menu['table'] && request()->route('action')==$name"  wire:navigate>
                        {{ ucfirst( __( config('lu_model_lang_prefix').($name) ) ) }} 
                    </flux:navlist.item>
                @endforeach
            </flux:navlist.group>
        </flux:navlist>
    @endforeach
</table>
