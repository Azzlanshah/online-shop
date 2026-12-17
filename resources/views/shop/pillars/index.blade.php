@extends('layouts.main')

@section('content')
    <div class="min-h-screen max-w-7xl bg-gray-950 mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <h1 class="text-3xl font-bold mb-12 uppercase text-center">Semua Pillar</h1>

        @foreach ($pillars as $pillar)
            <div class="bg-white mb-12">
                {{-- Header --}}
                <div class="py-6 overflow-hidden">
                    <div class="flex w-max animate-marquee-right">
                        {{-- Duplikat 2x: satu set = 10 item, total 20 item --}}
                        @for ($i = 0; $i < 2; $i++)
                            <div class="flex shrink-0">
                                @for ($j = 0; $j < 10; $j++)
                                    <h2 class="inline-block text-xl font-bold uppercase text-center mr-6 whitespace-nowrap" style="color: {{ $pillar->color }}">
                                        Pillar {{ $pillar->name }}
                                    </h2>
                                @endfor
                            </div>
                        @endfor
                    </div>
                </div>

                {{-- Body --}}
                <div class="flex py-6" style="background-color: {{ $pillar->color }}">

                    {{-- Kiri --}}
                    <div class="shrink-0 flex justify-center items-center w-100 h-100 mx-6">
                        {{-- <img src="{{ asset('assets/images/' . ($pillar->logo_path == null ? ' ' : $pillar->icon_path)) }}"
                            class="w-full h-full object-cover"> --}}
                        <img src="{{ asset('assets/logo/lotus_health.png') }}" class="w-64 h-64 aspect-square">
                    </div>

                    {{-- Kanan --}}
                    <div class="">
                        <div>
                            <div class="flex gap-2">
                                <p class="text-sm">Nama :</p>
                                <p class="text-md">{{ $pillar->name }}</p>
                            </div>
                            <div class="flex gap-2">
                                <p class="text-sm mt-1">Color :</p>
                                <p class="text-sm mt-1">{{ $pillar->color }}</p>
                            </div>
                        </div>
                        <div class="border-b-2 border-white/15 my-4"></div>
                        <div>
                            <div class="">
                                <p class="text-sm mt-1">Tujuan :</p>
                                <p class="text-sm mt-1">
                                    Lorem ipsum dolor, sit amet consectetur
                                    adipisicing elit. Quos, quisquam? Voluptates, nobis. Accusamus, architecto? Facilis
                                    cumque quasi dicta error hic earum, minima exercitationem ab natus, facere autem qui
                                    a omnis.
                                    <br>
                                    Lorem ipsum dolor sit amet consectetur adipisicing elit. Dolore dolorum sequi, quae
                                    cum error praesentium. Tenetur, dolores voluptas impedit harum consequuntur
                                    molestiae aut ea voluptate nobis autem nostrum voluptatum quas minus reiciendis
                                    quisquam quis adipisci quae est nihil aperiam deleniti reprehenderit similique sed
                                    laborum! Cumque.
                                </p>
                            </div>
                        </div>
                    </div>

                </div>

            </div>
        @endforeach
    </div>
    </div>
@endsection
