<?php

namespace App\Livewire;

use App\Models\Article;
use Livewire\Component;
use App\Models\Category;
use Illuminate\Support\Facades\Auth;

class CreateArticleForm extends Component
{
    public $title;
    public $description;
    public $price;
    public $category_id;   // cambia qui
    public $article;

    protected $rules = [
        'title' => 'required|min:5',
        'description' => 'required|min:10',
        'price' => 'required|numeric',
        'category_id' => 'required|exists:categories,id', // valida che esista nella tabella categories
    ];

    public function store()
    {
        $this->validate();

        $this->article = Article::create([
            'title' => $this->title,
            'description' => $this->description,
            'price' => $this->price,
            'category_id' => $this->category_id,  // usa category_id qui
            'user_id' => Auth::id(),
        ]);

        session()->flash('success', 'Articolo creato Correttamente');

        $this->reset(['title', 'description', 'price', 'category_id']);
    }

            public function render()
            {
                return view('livewire.create-article-form', [
                    'categories' => Category::all(),
                ]);
            }


}
