@extends('layouts.app')

@section('title', 'Bibliothèque UAZ')

@section('content')

@php
    $folders = [
         [
            'title' => 'Équipe',
            'desc'  => 'Équipe de la bibliothèque',
            'cover' => 'teams/teamCOver.jpg',

            'items' => [

                ['type'=>'image','file'=>'teams/teams.jpeg'],
                ['type'=>'image','file'=>'teams/teams2.jpeg'],
                ['type'=>'image','file'=>'teams/colleague1.jpeg'],
                ['type'=>'image','file'=>'teams/colleague2.jpeg'],
                ['type'=>'image','file'=>'teams/colleague3.jpeg'],
                ['type'=>'image','file'=>'teams/colleague6.jpeg'],
                ['type'=>'image','file'=>'teams/colleague4.jpeg'],
                ['type'=>'image','file'=>'teams/colleague7.jpeg'],
                ['type'=>'image','file'=>'teams/colleague5.jpeg'],


            ]
        ],

        [
            'title' => 'La bibliothèque',
            'desc'  => 'Vue immersive de la bibliothèque.',
            'cover' => 'salle/salle.jpeg',

            'items' => [
                ['type'=>'image','file'=>'salle/entree.jpeg'],
                ['type'=>'image','file'=>'salle/salle1.jpeg'],
                ['type'=>'image','file'=>'salle/salle2.jpeg'],
                ['type'=>'image','file'=>'salle/salle3.jpeg'],
                ['type'=>'image','file'=>'salle/salle4.jpeg'],
                ['type'=>'image','file'=>'salle/salle5.jpeg'],
                ['type'=>'image','file'=>'salle/salle6.jpeg'],
                ['type'=>'image','file'=>'salle/salle7.jpeg'],

            ]
        ],

        [
            'title' => 'Les collections',
            'desc'  => 'Fonds de la bibliothèque.',
            'cover' => 'collections/collection1.jpeg',

            'items' => [

                ['type'=>'image','file'=>'collections/collection1.jpeg'],
                ['type'=>'image','file'=>'collections/collection2.jpeg'],
                ['type'=>'image','file'=>'collections/collection3.jpeg'],
                ['type'=>'image','file'=>'collections/collection4.jpeg'],
                ['type'=>'image','file'=>'collections/collection5.jpeg'],
                ['type'=>'image','file'=>'collections/collection6.jpeg'],
                ['type'=>'image','file'=>'collections/collection7.jpeg'],
                ['type'=>'image','file'=>'collections/collection8.jpeg'],
                ['type'=>'image','file'=>'collections/collection9.jpeg'],
                ['type'=>'image','file'=>'collections/collection10.jpeg'],


            ]
        ],

         [
            'title' => 'La vie à la bibliothèque',
            'desc'  => 'Photos des quotidien.',
            'cover' => 'libraryLife/couverture.jpeg',

            'items' => [

                ['type'=>'image','file'=>'libraryLife/library1.jpeg'],
                ['type'=>'image','file'=>'libraryLife/library2.jpeg'],
                ['type'=>'image','file'=>'libraryLife/library3.jpeg'],
                ['type'=>'image','file'=>'libraryLife/library4.jpeg'],
                ['type'=>'image','file'=>'libraryLife/library5.jpeg'],
                ['type'=>'image','file'=>'libraryLife/library6.jpeg'],
                ['type'=>'image','file'=>'libraryLife/library7.jpeg'],
                ['type'=>'image','file'=>'libraryLife/library8.jpeg'],
                ['type'=>'image','file'=>'libraryLife/library9.jpeg'],
                ['type'=>'image','file'=>'libraryLife/library10.jpg'],





            ]
        ],

        [
            'title' => 'Vlogs & Vidéos',
            'desc'  => 'vidéo.',
            'cover' => 'vlogs/couverture.png',
            'thumb'=>  'vlogs/couverture.png',

            'items' => [

                [
                    'type'  => 'video',
                    'file'  => 'vlogs/vlog1.mp4',
                    'thumb' => 'vlogs/couverture.png'
                ],





            ]
        ]

    ];
@endphp

<div
    x-data="{
        folders:@js($folders),

        selectedFolder:null,
        active:0,
        interval:null,
        transitioning:false,

        openFolder(index){

            this.selectedFolder=index
            this.active=0

            let hasVideo = this.folders[index].items.some(
                item => item.type === 'video'
            )

            if(!hasVideo){
                this.startSlider()
            }

        },
        closeFolder(){

            document.querySelectorAll('video').forEach(v=>{
                v.pause()
            })

            clearInterval(this.interval)

            this.selectedFolder=null
        },

        next(){

            if(this.selectedFolder===null) return

            document.querySelectorAll('video').forEach(v=>{
                v.pause()
            })

            this.transitioning = true

            setTimeout(() => {

                let items=this.folders[this.selectedFolder].items

                this.active=(this.active+1)%items.length

                setTimeout(() => {
                    this.transitioning = false
                },100)

            },500)

        },

        prev(){

            if(this.selectedFolder===null) return

            document.querySelectorAll('video').forEach(v=>{
                v.pause()
            })

            this.transitioning = true

            setTimeout(() => {

                let items=this.folders[this.selectedFolder].items

                this.active=(this.active-1+items.length)%items.length

                setTimeout(() => {
                    this.transitioning = false
                },100)

            },300)

        },

        startSlider(){

            clearInterval(this.interval)

            let items = this.folders[this.selectedFolder].items

            if(items.length <= 1) return

            this.interval = setInterval(() => {

                let current = items[this.active]

                //  Ne pas avancer automatiquement sur les vidéos
                if(current.type === 'video'){
                    return
                }

                this.next()

            }, 3000)

        },

        init(){

            window.addEventListener('keydown',(e)=>{

                if(this.selectedFolder===null) return

                if(e.key==='ArrowRight'){
                    this.next()
                }

                if(e.key==='ArrowLeft'){
                    this.prev()
                }

                if(e.key==='Escape'){
                    this.closeFolder()
                }

            })

        },
    }"

    class="max-w-7xl mx-auto px-6 py-10">

    <div class="grid md:grid-cols-3 xl:grid-cols-4 gap-8">

        <template x-for="(folder,index) in folders">

            <div
                @click="openFolder(index)"

                class="group cursor-pointer rounded-3xl overflow-hidden
                       bg-white shadow-xl hover:-translate-y-2
                       transition-all duration-500">

                <div class="h-60 overflow-hidden">

                    <img
                        :src="'/images/virtual-tour/' + folder.cover"

                        class="w-full h-full object-cover
                            group-hover:scale-110
                            transition duration-700">
                </div>

                <div class="p-5">

                    <h3
                        class="font-bold text-xl"
                        x-text="folder.title">
                    </h3>

                    <p
                        class="text-gray-500 text-sm mt-2"
                        x-text="folder.desc">
                    </p>

                    <div
                        class="mt-3 text-blue-600 text-sm font-semibold">



                        <span x-text="folder.items.length"></span>
                        éléments


                    </div>

                </div>

            </div>

        </template>

    </div>



    <template x-if="selectedFolder !== null">

        <div
            x-transition:enter="transition ease-out duration-500"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"

            x-transition:leave="transition ease-in duration-300"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"

            class="fixed inset-0 z-50 bg-black/95 overflow-hidden">



            <!-- CLOSE -->
            <button
                @click="closeFolder()"

                class="absolute top-6 right-6 z-50

                    px-5 py-2

                    rounded-2xl

                    bg-white/10
                    backdrop-blur-xl

                    border border-white/20

                    text-white">

                ✕ Fermer
            </button>

            <!-- PREV -->
            <button
                @click="prev()"

                class="absolute left-6 top-1/2 -translate-y-1/2 z-50

                    w-12 h-12

                    rounded-full

                    bg-white/10
                    backdrop-blur-xl

                    text-white">

                ←
            </button>

            <!-- NEXT -->
            <button
                @click="next()"

                class="absolute right-6 top-1/2 -translate-y-1/2 z-50

                    w-12 h-12

                    rounded-full

                    bg-white/10
                    backdrop-blur-xl

                    text-white">

                →
            </button>
            <div class="absolute top-6 left-6 z-50">

                <div class="px-4 py-2 rounded-2xl
                            bg-black/20 backdrop-blur-xl
                            border border-white/20">

                    <span class="text-white font-semibold">

                        <span x-text="active + 1"></span>
                        /
                        <span x-text="folders[selectedFolder].items.length"></span>

                    </span>

                </div>

            </div>

            <!-- CONTENT -->
            <div class="h-screen flex items-center justify-center">

                <template
                    x-if="folders[selectedFolder].items[active].type==='image'">

                   <div class="relative  overflow-hidden rounded-[30px]">

                        <img
                            :key="folders[selectedFolder].items[active].file"
                            :src="'/images/virtual-tour/' + folders[selectedFolder].items[active].file"

                            class="
                                max-w-[90%]
                                max-h-[85vh]
                                object-contain
                                rounded-[30px]
                                shadow-[0_25px_80px_rgba(0,0,0,0.55)]"

                                x-transition:enter="transition ease-out duration-1000"
                                x-transition:enter-start="opacity-0 scale-95"
                                x-transition:enter-end="opacity-100 scale-100"
                        >

                    </div>
                </template>

                <template x-if="folders[selectedFolder].items[active].type === 'video'">

                    <div x-data="{playing:true}" class="relative">

                        <video
                            id="tourVideo"
                            autoplay
                            playsinline
                            :key="folders[selectedFolder].items[active].file"
                            :src="'/images/virtual-tour/' + folders[selectedFolder].items[active].file"

                             :class="transitioning
                            ? 'opacity-0 scale-[1.08]'
                            : 'opacity-100 scale-100'"
                            class="max-w-[90%]
                                max-h-[85vh]
                                object-contain
                                rounded-[30px]
                                shadow-[0_25px_80px_rgba(0,0,0,0.5)]

                                transition-all
                                duration-700
                                ease-out">
                        </video>

                        <button
                            @click="
                                let v=document.getElementById('tourVideo');

                                if(v.paused){
                                    v.play();
                                    playing=true;
                                }else{
                                    v.pause();
                                    playing=false;
                                }
                            "

                            class="absolute bottom-6 right-6
                                w-14 h-14
                                rounded-full
                                bg-white/10
                                backdrop-blur-xl
                                border border-white/20
                                text-white text-xl">

                            <span x-show="playing">⏸</span>
                            <span x-show="!playing">▶</span>

                        </button>

                    </div>

                </template>

            </div>



            <!-- THUMBNAILS -->
            <div
                class="absolute bottom-6 left-1/2
                    -translate-x-1/2

                    flex gap-3

                    px-4 py-3

                    rounded-[30px]

                    bg-white/10
                    backdrop-blur-2xl">

                <template
                    x-for="(item,index) in folders[selectedFolder].items">

                    <button
                        @click="active=index"

                        :class="
                            active===index
                            ? 'ring-2 ring-white scale-105'
                            : 'opacity-60'
                        "

                        class="w-16 h-16

                            rounded-2xl

                            overflow-hidden

                            transition">

                        <template x-if="item.type==='image'">

                            <img
                                :src="'/images/virtual-tour/' + item.file"

                                class="w-full h-full object-cover">
                        </template>

                        <template x-if="item.type==='video'">

                            <div class="relative w-full h-full">

                                <img
                                    :src="'/images/virtual-tour/' + item.thumb"
                                    class="w-full h-full object-cover">

                                <div
                                    class="absolute inset-0
                                        flex items-center justify-center
                                        bg-black/20">




                                </div>

                            </div>

                        </template>
                        count

                    </button>

                </template>

            </div>

        </div>

    </template>




</div>
<style>
@keyframes cinematicZoom {

    0%{
        transform: scale(1) translateX(-10px);
    }

    100%{
        transform: scale(1.08) translateX(10px);
    }

}

.gallery-image{
    animation: cinematicZoom 5s ease-out forwards;
}
@keyframes kenburns {
    from {
        transform: scale(1);
    }
    to {
        transform: scale(1.04);
    }
}

.kenburns {
    animation: kenburns 6s ease-in-out forwards;
}
</style>
@endsection
