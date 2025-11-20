@extends('layouts.blog')

@section('title', 'NexusBlog - Partagez vos idées')

@section('content')
<section id="post1" class="py-16 bg-gray-50 ">
            <div class="container mx-auto px-4 max-w-4xl">
                <article class="bg-white rounded-2xl shadow-lg overflow-hidden">
                    <div class="p-8">
                       
                       
                        <h2 class="text-3xl font-bold text-secondary mb-4">{{$post->title}}</h2>
                       
                        <div class="flex items-center text-gray-600 mb-8">
                            <div class="flex items-center mr-6">
                                <div class="bg-[#028090] w-10 h-10 rounded-full bg-primary flex items-center justify-center text-white font-bold mr-3">JD</div>
                                <div>
                                    <p class="font-medium text-gray-800">{{ $post->user->name }}</p>
                                    <p class="text-sm">12 mai 2023 · 8 min de lecture</p>
                                </div>
                            </div>
                            <div class="flex space-x-4">
                                <button class="text-gray-500 hover:text-primary transition-colors">
                                    <i class="far fa-heart"></i> <span class="ml-1">42</span>
                                </button>
                                <button class="text-gray-500 hover:text-primary transition-colors">
                                    <i class="far fa-comment"></i> <span class="ml-1">12</span>
                                </button>
                                <button class="text-gray-500 hover:text-primary transition-colors">
                                    <i class="fas fa-share"></i>
                                </button>
                            </div>
                        </div>
                       
                        <div class="prose max-w-none text-gray-700 mb-8">
                            <p class="text-lg mb-4">{{ $post->content }}</p>
                        </div>
                       
                        <div class="border-t border-gray-200 pt-8 mb-8">
                            <h3 class="text-xl font-bold text-secondary mb-6">Commentaires ({{ $post->comments->count() }})</h3>
                           
                            <!-- Commentaire 1 -->
                            @forelse ($post->comments as $comment) 
                                
                           
                            <div class="bg-gray-50 rounded-xl p-6 mb-6">
                                <div class=" flex justify-between items-center mb-4">
                                    <div class=" flex items-center">
                                        <div class="bg-[#028090]  w-8 h-8 rounded-full bg-secondary flex items-center justify-center text-white text-sm font-bold mr-3">AL</div>
                                        <div>
                                            <p class="font-medium text-gray-800"> {{ $comment->user->name }} </p>
                                            <p class="text-xs text-gray-500">{{$post->created_at->format('d M Y') }}</p>
                                        </div>
                                    </div>
                                    <button class="text-gray-500 hover:text-primary transition-colors">
                                        <i class="far fa-heart"></i> <span class="ml-1">3</span>
                                    </button>
                                </div>
                                <p class="text-gray-700">{{ $comment->content }}</p>
                                
                            </div>
                           @empty
                                aucun commentaire pour le moment. Soyez le premier à commenter !
                            @endforelse
                          
                        
                           
                            <!-- Formulaire de commentaire -->
                            <form class="mt-8" method="POST" action="{{ route('comments.store', $post) }}">
                                @csrf
                                @method('POST')
                                <h4 class="text-lg font-medium text-secondary mb-4">Ajouter un commentaire</h4>
                                <div class="mb-4">
                                    <label for="comment-content" class="block text-gray-700 mb-2 font-medium">Commentaire</label>
                                    <textarea id="comment-content" name= "content" rows="4" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent"></textarea>
                                </div>
                                <button type="submit" class=" bg-[#B8F3FF] text-[#2D3142] font-bold px-6 py-3 rounded-lg hover:bg-blue-300 transition-colors shadow-lg">
                                    Publier le commentaire
                                </button>
                            </form>
                        </div>
                    </div>
                </article>
               
                <div class="text-center mt-8">
                    <a href="#posts" class="inline-flex items-center text-primary font-medium hover:text-secondary transition-colors">
                        <i class="fas fa-arrow-left mr-2"></i> Retour aux articles
                    </a>
                </div>
            </div>
        </section>

        <!-- Section Création d'article -->
        <section id="create" class="py-16 bg-white hidden">
            <div class="container mx-auto px-4 max-w-3xl">
                <div class="text-center mb-12">
                    <h2 class="text-3xl font-bold text-secondary mb-4">Publier un nouvel article</h2>
                    <p class="text-gray-600">Partagez vos connaissances et expériences avec la communauté</p>
                </div>
               
                <form class="bg-gray-50 rounded-2xl shadow-md p-8">
                    <div class="mb-6">
                        <label for="post-title" class="block text-gray-700 mb-2 font-medium">Titre de l'article</label>
                        <input type="text" id="post-title" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent" placeholder="Donnez un titre accrocheur à votre article">
                    </div>
                   
                    <div class="mb-6">
                        <label for="post-category" class="block text-gray-700 mb-2 font-medium">Catégorie</label>
                        <select id="post-category" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
                            <option value="">Sélectionnez une catégorie</option>
                            <option value="dev">Développement Web</option>
                            <option value="design">Design UI/UX</option>
                            <option value="productivity">Productivité</option>
                            <option value="tools">Outils</option>
                            <option value="career">Carrière</option>
                        </select>
                    </div>
                   
                    <div class="mb-6">
                        <label for="post-content" class="block text-gray-700 mb-2 font-medium">Contenu</label>
                        <textarea id="post-content" rows="12" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent" placeholder="Rédigez votre article ici..."></textarea>
                    </div>
                   
                    <div class="mb-6">
                        <label for="post-tags" class="block text-gray-700 mb-2 font-medium">Tags</label>
                        <input type="text" id="post-tags" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent" placeholder="Séparer les tags par des virgules">
                    </div>
                   
                    <div class="flex flex-col sm:flex-row justify-between gap-4">
                        <a href="#posts" class="bg-gray-300 text-gray-700 px-6 py-3 rounded-lg hover:bg-gray-400 transition-colors font-medium text-center">
                            Annuler
                        </a>
                        <button type="submit" class="bg-primary text-white px-6 py-3 rounded-lg hover:bg-secondary transition-colors font-medium">
                            <i class="fas fa-paper-plane mr-2"></i> Publier l'article
                        </button>
                    </div>
                </form>
            </div>
        </section>
@endsection




