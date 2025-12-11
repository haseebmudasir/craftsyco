<div>
<nav x-data="{ open: false }" class="bg-white border-b border-gray-100">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                @php
                    $categories = \App\Models\Category::where('is_active', true)->orderBy('name')->get();
                    $cartCount = count(session('cart', []));
                @endphp
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('home') }}" class="flex items-center">
                        <span style="font-size: 1.5rem; font-weight: 700; color: #6B3F69;">CraftsyCo</span>
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="hidden space-x-8 sm:ms-10 sm:flex sm:items-center">
                    <x-nav-link href="{{ route('home') }}" :active="request()->routeIs('home')">
                        {{ __('Home') }}
                    </x-nav-link>
                    <!-- Global Search -->
                    <div class="relative flex items-center space-x-2">
                        <select id="nav-search-category" class="border border-gray-300 rounded-md px-2 py-2 text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-indigo-400 focus:border-indigo-400">
                            <option value="all">All</option>
                            <option value="general">General</option>
                            <option value="gifts">Gifts</option>
                            <option value="customized">Customized</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->name }}">{{ $category->name }}</option>
                            @endforeach
                        </select>
                        <div class="relative">
                            <input id="nav-search-input" type="text" placeholder="Search products..." class="border border-gray-300 rounded-md px-3 py-2 text-sm w-56 focus:outline-none focus:ring-2 focus:ring-indigo-400 focus:border-indigo-400" autocomplete="off">
                            <div id="nav-search-dropdown" class="absolute left-0 right-0 mt-1 bg-white shadow-xl rounded-md border border-gray-200 max-h-80 overflow-auto hidden z-50">
                                <div id="nav-search-empty" class="px-3 py-2 text-sm text-gray-500">Start typing to search.</div>
                                <div id="nav-search-results"></div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Our Collection Dropdown -->
                    <div class="relative flex items-center">
                        <x-dropdown align="left" width="48">
                            <x-slot name="trigger">
                                <span class="inline-flex rounded-md">
                                    <button type="button" class="inline-flex items-center px-1 pt-1 border-b-2 {{ request()->routeIs('gifts') || request()->routeIs('customized') || request()->routeIs('category.*') ? 'border-indigo-400 text-gray-900' : 'border-transparent text-gray-500' }} text-sm font-medium leading-5 hover:text-gray-700 hover:border-gray-300 focus:outline-none focus:text-gray-700 focus:border-gray-300 transition duration-150 ease-in-out">
                                        {{ __('Our Collection') }}
                                        <svg class="ms-1 -me-0.5 size-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                                        </svg>
                                    </button>
                                </span>
                            </x-slot>

                            <x-slot name="content">
                                <x-dropdown-link href="{{ route('gifts') }}">
                                    {{ __('Gifts') }}
                                </x-dropdown-link>
                                <x-dropdown-link href="{{ route('customized') }}">
                                    {{ __('Customized') }}
                                </x-dropdown-link>
                                @if($categories->count() > 0)
                                    <div class="border-t border-gray-200"></div>
                                    @foreach($categories as $category)
                                        <x-dropdown-link href="{{ route('category', $category->slug) }}">
                                            {{ $category->name }}
                                        </x-dropdown-link>
                                    @endforeach
                                @endif
                            </x-slot>
                        </x-dropdown>
                    </div>
                    
                    <x-nav-link href="{{ route('contact') }}" :active="request()->routeIs('contact')">
                        {{ __('Contact') }}
                    </x-nav-link>
                    <a href="{{ route('cart.index') }}" class="inline-flex items-center px-1 pt-1 border-b-2 {{ request()->routeIs('cart.*') ? 'border-indigo-400 text-gray-900' : 'border-transparent text-gray-500' }} text-sm font-medium leading-5 hover:text-gray-700 hover:border-gray-300 focus:outline-none focus:text-gray-700 focus:border-gray-300 transition duration-150 ease-in-out">
                        🛒 Cart
                        @if($cartCount > 0)
                            <span style="background: #e74c3c; color: white; border-radius: 50%; padding: 2px 6px; font-size: 0.75rem; margin-left: 5px;">{{ $cartCount }}</span>
                        @endif
                    </a>
                    @auth
                        @if(Auth::user()->user == 1)
                            <a href="{{ route('admin.index') }}" class="inline-flex items-center px-1 pt-1 border-b-2 {{ request()->routeIs('admin.*') ? 'border-red-500 text-red-600' : 'border-transparent text-red-500' }} text-sm font-semibold leading-5 hover:text-red-700 hover:border-red-300 focus:outline-none focus:text-red-700 focus:border-red-300 transition duration-150 ease-in-out">
                                {{ __('Admin') }}
                            </a>
                        @endif
                    @endauth
                </div>
            </div>

            @auth
            <div class="hidden sm:flex sm:items-center sm:ms-6">
                <!-- Teams Dropdown -->
                @if (Laravel\Jetstream\Jetstream::hasTeamFeatures())
                    <div class="ms-3 relative">
                        <x-dropdown align="right" width="60">
                            <x-slot name="trigger">
                                <span class="inline-flex rounded-md">
                                    <button type="button" class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 bg-white hover:text-gray-700 focus:outline-none focus:bg-gray-50 active:bg-gray-50 transition ease-in-out duration-150">
                                        {{ Auth::user()->currentTeam->name }}

                                        <svg class="ms-2 -me-0.5 size-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 15L12 18.75 15.75 15m-7.5-6L12 5.25 15.75 9" />
                                        </svg>
                                    </button>
                                </span>
                            </x-slot>

                            <x-slot name="content">
                                <div class="w-60">
                                    <!-- Team Management -->
                                    <div class="block px-4 py-2 text-xs text-gray-400">
                                        {{ __('Manage Team') }}
                                    </div>

                                    <!-- Team Settings -->
                                    <x-dropdown-link href="{{ route('teams.show', Auth::user()->currentTeam->id) }}">
                                        {{ __('Team Settings') }}
                                    </x-dropdown-link>

                                    @can('create', Laravel\Jetstream\Jetstream::newTeamModel())
                                        <x-dropdown-link href="{{ route('teams.create') }}">
                                            {{ __('Create New Team') }}
                                        </x-dropdown-link>
                                    @endcan

                                    <!-- Team Switcher -->
                                    @if (Auth::user()->allTeams()->count() > 1)
                                        <div class="border-t border-gray-200"></div>

                                        <div class="block px-4 py-2 text-xs text-gray-400">
                                            {{ __('Switch Teams') }}
                                        </div>

                                        @foreach (Auth::user()->allTeams() as $team)
                                            <x-switchable-team :team="$team" />
                                        @endforeach
                                    @endif
                                </div>
                            </x-slot>
                        </x-dropdown>
                    </div>
                @endif

                <!-- Settings Dropdown -->
                <div class="ms-3 relative">
                    <x-dropdown align="right" width="48">
                        <x-slot name="trigger">
                            @if (Laravel\Jetstream\Jetstream::managesProfilePhotos())
                                <button class="flex text-sm border-2 border-transparent rounded-full focus:outline-none focus:border-gray-300 transition">
                                    <img class="size-8 rounded-full object-cover" src="{{ Auth::user()->profile_photo_url }}" alt="{{ Auth::user()->name }}" />
                                </button>
                            @else
                                <span class="inline-flex rounded-md">
                                    <button type="button" class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 bg-white hover:text-gray-700 focus:outline-none focus:bg-gray-50 active:bg-gray-50 transition ease-in-out duration-150">
                                        {{ Auth::user()->name }}

                                        <svg class="ms-2 -me-0.5 size-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                                        </svg>
                                    </button>
                                </span>
                            @endif
                        </x-slot>

                        <x-slot name="content">
                            <!-- Account Management -->
                            <div class="block px-4 py-2 text-xs text-gray-400">
                                {{ __('Manage Account') }}
                            </div>

                            <x-dropdown-link href="{{ route('profile.show') }}">
                                {{ __('Profile') }}
                            </x-dropdown-link>

                            @if (Laravel\Jetstream\Jetstream::hasApiFeatures())
                                <x-dropdown-link href="{{ route('api-tokens.index') }}">
                                    {{ __('API Tokens') }}
                                </x-dropdown-link>
                            @endif

                            <div class="border-t border-gray-200"></div>

                            <!-- Authentication -->
                            <form method="POST" action="{{ route('logout') }}" x-data>
                                @csrf

                                <x-dropdown-link href="{{ route('logout') }}"
                                         @click.prevent="$root.submit();">
                                    {{ __('Log Out') }}
                                </x-dropdown-link>
                            </form>
                        </x-slot>
                    </x-dropdown>
                </div>
            </div>
            @else
            <!-- Guest Navigation -->
            <div class="hidden sm:flex sm:items-center sm:ms-6">
                <a href="{{ route('login') }}" class="text-gray-500 hover:text-gray-700 px-3 py-2 rounded-md text-sm font-medium">
                    {{ __('Log in') }}
                </a>
                @if (Route::has('register'))
                    <a href="{{ route('register') }}" class="ml-4 bg-gray-900 text-white px-4 py-2 rounded-md text-sm font-medium hover:bg-gray-800">
                        {{ __('Register') }}
                    </a>
                @endif
            </div>
            @endauth

            <!-- Hamburger -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none focus:bg-gray-100 focus:text-gray-500 transition duration-150 ease-in-out">
                    <svg class="size-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden">
        <div class="pt-2 pb-3 space-y-1">
            <x-responsive-nav-link href="{{ route('home') }}" :active="request()->routeIs('home')">
                {{ __('Home') }}
            </x-responsive-nav-link>
            
            <div class="block pl-3 pr-4 py-2 text-base font-medium text-gray-600">
                {{ __('Our Collection') }}
            </div>
            <a href="{{ route('gifts') }}" class="block pl-6 pr-4 py-2 border-l-4 {{ request()->routeIs('gifts') ? 'border-indigo-400 bg-indigo-50 text-indigo-700' : 'border-transparent text-gray-600' }} text-base font-medium leading-5 focus:outline-none focus:bg-gray-50 focus:border-gray-300 focus:text-gray-700 transition duration-150 ease-in-out">
                {{ __('Gifts') }}
            </a>
            <a href="{{ route('customized') }}" class="block pl-6 pr-4 py-2 border-l-4 {{ request()->routeIs('customized') ? 'border-indigo-400 bg-indigo-50 text-indigo-700' : 'border-transparent text-gray-600' }} text-base font-medium leading-5 focus:outline-none focus:bg-gray-50 focus:border-gray-300 focus:text-gray-700 transition duration-150 ease-in-out">
                {{ __('Customized') }}
            </a>
            @foreach($categories as $category)
                <a href="{{ route('category', $category->slug) }}" class="block pl-6 pr-4 py-2 border-l-4 {{ request()->routeIs('category.*') && request()->route('slug') == $category->slug ? 'border-indigo-400 bg-indigo-50 text-indigo-700' : 'border-transparent text-gray-600' }} text-base font-medium leading-5 focus:outline-none focus:bg-gray-50 focus:border-gray-300 focus:text-gray-700 transition duration-150 ease-in-out">
                    {{ $category->name }}
                </a>
            @endforeach
            
            <x-responsive-nav-link href="{{ route('contact') }}" :active="request()->routeIs('contact')">
                {{ __('Contact') }}
            </x-responsive-nav-link>
            <!-- Mobile Search -->
            <div class="px-4 py-2">
                <label for="nav-search-input-mobile" class="block text-sm font-semibold text-gray-700 mb-1">Search products</label>
                <div class="flex gap-2">
                    <select id="nav-search-category-mobile" class="w-32 border border-gray-300 rounded-md px-2 py-2 text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-indigo-400 focus:border-indigo-400">
                        <option value="all">All</option>
                        <option value="general">General</option>
                        <option value="gifts">Gifts</option>
                        <option value="customized">Customized</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->name }}">{{ $category->name }}</option>
                        @endforeach
                    </select>
                    <div class="relative flex-1">
                        <input id="nav-search-input-mobile" type="text" placeholder="Search products..." class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-400 focus:border-indigo-400" autocomplete="off">
                        <div id="nav-search-dropdown-mobile" class="absolute left-0 right-0 mt-1 bg-white shadow-xl rounded-md border border-gray-200 max-h-72 overflow-auto hidden z-50">
                            <div id="nav-search-empty-mobile" class="px-3 py-2 text-sm text-gray-500">Start typing to search.</div>
                            <div id="nav-search-results-mobile"></div>
                        </div>
                    </div>
                </div>
            </div>
            <a href="{{ route('cart.index') }}" class="block pl-3 pr-4 py-2 border-l-4 {{ request()->routeIs('cart.*') ? 'border-indigo-400 bg-indigo-50 text-indigo-700' : 'border-transparent text-gray-600' }} text-base font-medium leading-5 focus:outline-none focus:bg-gray-50 focus:border-gray-300 focus:text-gray-700 transition duration-150 ease-in-out">
                🛒 Cart
                @if($cartCount > 0)
                    <span style="background: #e74c3c; color: white; border-radius: 50%; padding: 2px 6px; font-size: 0.75rem; margin-left: 5px;">{{ $cartCount }}</span>
                @endif
            </a>
            @auth
                @if(Auth::user()->user == 1)
                    <a href="{{ route('admin.index') }}" class="block pl-3 pr-4 py-2 border-l-4 {{ request()->routeIs('admin.*') ? 'border-red-500 bg-red-50 text-red-700' : 'border-transparent text-red-600 hover:bg-gray-50 hover:border-gray-300 hover:text-red-700' }} text-base font-semibold leading-5 focus:outline-none focus:bg-gray-50 focus:border-gray-300 focus:text-red-700 transition duration-150 ease-in-out">
                        {{ __('Admin') }}
                    </a>
                @endif
            @endauth
        </div>

        @auth
        <!-- Responsive Settings Options -->
        <div class="pt-4 pb-1 border-t border-gray-200">
            <div class="flex items-center px-4">
                @if (Laravel\Jetstream\Jetstream::managesProfilePhotos())
                    <div class="shrink-0 me-3">
                        <img class="size-10 rounded-full object-cover" src="{{ Auth::user()->profile_photo_url }}" alt="{{ Auth::user()->name }}" />
                    </div>
                @endif

                <div>
                    <div class="font-medium text-base text-gray-800">{{ Auth::user()->name }}</div>
                    <div class="font-medium text-sm text-gray-500">{{ Auth::user()->email }}</div>
                </div>
            </div>

            <div class="mt-3 space-y-1">
                <!-- Account Management -->
                <x-responsive-nav-link href="{{ route('profile.show') }}" :active="request()->routeIs('profile.show')">
                    {{ __('Profile') }}
                </x-responsive-nav-link>

                @if (Laravel\Jetstream\Jetstream::hasApiFeatures())
                    <x-responsive-nav-link href="{{ route('api-tokens.index') }}" :active="request()->routeIs('api-tokens.index')">
                        {{ __('API Tokens') }}
                    </x-responsive-nav-link>
                @endif

                <!-- Authentication -->
                <form method="POST" action="{{ route('logout') }}" x-data>
                    @csrf

                    <x-responsive-nav-link href="{{ route('logout') }}"
                               @click.prevent="$root.submit();">
                        {{ __('Log Out') }}
                    </x-responsive-nav-link>
                </form>

                <!-- Team Management -->
                @if (Laravel\Jetstream\Jetstream::hasTeamFeatures())
                    <div class="border-t border-gray-200"></div>

                    <div class="block px-4 py-2 text-xs text-gray-400">
                        {{ __('Manage Team') }}
                    </div>

                    <!-- Team Settings -->
                    <x-responsive-nav-link href="{{ route('teams.show', Auth::user()->currentTeam->id) }}" :active="request()->routeIs('teams.show')">
                        {{ __('Team Settings') }}
                    </x-responsive-nav-link>

                    @can('create', Laravel\Jetstream\Jetstream::newTeamModel())
                        <x-responsive-nav-link href="{{ route('teams.create') }}" :active="request()->routeIs('teams.create')">
                            {{ __('Create New Team') }}
                        </x-responsive-nav-link>
                    @endcan

                    <!-- Team Switcher -->
                    @if (Auth::user()->allTeams()->count() > 1)
                        <div class="border-t border-gray-200"></div>

                        <div class="block px-4 py-2 text-xs text-gray-400">
                            {{ __('Switch Teams') }}
                        </div>

                        @foreach (Auth::user()->allTeams() as $team)
                            <x-switchable-team :team="$team" component="responsive-nav-link" />
                        @endforeach
                    @endif
                @endif
            </div>
        </div>
        @else
        <!-- Guest Responsive Menu -->
        <div class="pt-2 pb-3 space-y-1">
            <a href="{{ route('login') }}" class="block px-4 py-2 text-base font-medium text-gray-500 hover:text-gray-700 hover:bg-gray-50">
                {{ __('Log in') }}
            </a>
            @if (Route::has('register'))
                <a href="{{ route('register') }}" class="block px-4 py-2 text-base font-medium text-gray-500 hover:text-gray-700 hover:bg-gray-50">
                    {{ __('Register') }}
                </a>
            @endif
        </div>
        @endauth
    </div>
</nav>
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const input = document.getElementById('nav-search-input');
        const category = document.getElementById('nav-search-category');
        const dropdown = document.getElementById('nav-search-dropdown');
        const resultsBox = document.getElementById('nav-search-results');
        const emptyState = document.getElementById('nav-search-empty');
        const inputMobile = document.getElementById('nav-search-input-mobile');
        const categoryMobile = document.getElementById('nav-search-category-mobile');
        const dropdownMobile = document.getElementById('nav-search-dropdown-mobile');
        const resultsBoxMobile = document.getElementById('nav-search-results-mobile');
        const emptyStateMobile = document.getElementById('nav-search-empty-mobile');
        let debounceTimer;

        const renderResults = (items, box, emptyEl) => {
            box.innerHTML = '';
            if (!items.length) {
                if (emptyEl) {
                    emptyEl.textContent = 'No matching products.';
                    emptyEl.classList.remove('hidden');
                }
                return;
            }
            if (emptyEl) emptyEl.classList.add('hidden');
            items.forEach((item) => {
                const link = document.createElement('a');
                link.href = item.url;
                link.className = 'flex items-center px-3 py-2 space-x-3 hover:bg-gray-50 text-sm text-gray-800';
                link.innerHTML = `
                    <img src="${item.image_url}" class="w-10 h-10 rounded object-cover flex-shrink-0" alt="${item.name}">
                    <div class="flex flex-col">
                        <span class="font-semibold">${item.name}</span>
                        <span class="text-xs text-indigo-600">${item.category}</span>
                        <span class="text-xs text-gray-700">${item.price}</span>
                    </div>
                `;
                box.appendChild(link);
            });
        };

        const fetchResults = (term, cat, targetDropdown, targetBox, targetEmpty) => {

            if (!term && (cat === 'all' || !cat)) {
                targetDropdown.classList.add('hidden');
                if (targetEmpty) {
                    targetEmpty.textContent = 'Start typing to search.';
                    targetEmpty.classList.remove('hidden');
                }
                targetBox.innerHTML = '';
                return;
            }

            axios.get('{{ route('products.search') }}', {
                params: { term, category: cat }
            }).then((response) => {
                renderResults(response.data || [], targetBox, targetEmpty);
                targetDropdown.classList.remove('hidden');
            }).catch(() => {
                if (targetEmpty) {
                    targetEmpty.textContent = 'Error loading results.';
                    targetEmpty.classList.remove('hidden');
                }
                targetDropdown.classList.remove('hidden');
            });
        };

        input.addEventListener('keyup', () => {
            clearTimeout(debounceTimer);
            debounceTimer = setTimeout(() => fetchResults(input.value.trim(), category.value, dropdown, resultsBox, emptyState), 250);
        });

        category.addEventListener('change', () => fetchResults(input.value.trim(), category.value, dropdown, resultsBox, emptyState));

        if (inputMobile && categoryMobile) {
            inputMobile.addEventListener('keyup', () => {
                clearTimeout(debounceTimer);
                debounceTimer = setTimeout(() => fetchResults(inputMobile.value.trim(), categoryMobile.value, dropdownMobile, resultsBoxMobile, emptyStateMobile), 250);
            });

            categoryMobile.addEventListener('change', () => fetchResults(inputMobile.value.trim(), categoryMobile.value, dropdownMobile, resultsBoxMobile, emptyStateMobile));
        }

        document.addEventListener('click', (event) => {
            if (!event.target.closest('#nav-search-dropdown') && !event.target.closest('#nav-search-input') && !event.target.closest('#nav-search-category')) {
                dropdown.classList.add('hidden');
            }
            if (!event.target.closest('#nav-search-dropdown-mobile') && !event.target.closest('#nav-search-input-mobile') && !event.target.closest('#nav-search-category-mobile')) {
                dropdownMobile?.classList.add('hidden');
            }
        });
    });
</script>
