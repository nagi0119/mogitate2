@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('css/index.css') }}">
@endsection

@section('content')
<div class="product-page">
    <div class="product-page__inner">
        <div class="sidebar">
            <h1 class="sidebar__title">商品一覧</h1>

            <form action="/products/search" method="get" class="search-form">
                <input
                    type="text"
                    name="keyword"
                    value="{{ request('keyword') }}"
                    placeholder="商品名で検索"
                    class="search-form__input">

                <button type="submit" class="search-form__button">検索</button>

                <div class="sort-area">
                    <p class="sort-area__title">価格順で表示</p>

                    <select name="sort" class="sort-area__select" onchange="this.form.submit()">
                        <option value="">価格で並べ替え</option>
                        <option value="high" {{ request('sort') === 'high' ? 'selected' : '' }}>高い順に表示</option>
                        <option value="low" {{ request('sort') === 'low' ? 'selected' : '' }}>低い順に表示</option>
                    </select>

                    @if(request('sort') === 'high')
                    <div class="sort-tag">
                        <span class="sort-tag__text">高い順に表示</span>
                        <a href="/products/search?keyword={{ request('keyword') }}" class="sort-tag__remove">×</a>
                    </div>
                    @elseif(request('sort') === 'low')
                    <div class="sort-tag">
                        <span class="sort-tag__text">低い順に表示</span>
                        <a href="/products/search?keyword={{ request('keyword') }}" class="sort-tag__remove">×</a>
                    </div>
                    @endif
                </div>
            </form>
        </div>

        <div class="product-content">
            <div class="product-content__header">
                <a href="/products/register" class="add-button">+ 商品を追加</a>
            </div>

            <div class="product-list">
                @foreach ($products as $product)
                <a href="/products/detail/{{ $product->id }}" class="product-card">
                    <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="product-card__image">
                    <div class="product-card__body">
                        <p class="product-card__name">{{ $product->name }}</p>
                        <p class="product-card__price">¥{{ number_format($product->price) }}</p>
                    </div>
                </a>
                @endforeach
            </div>

            @if ($products->lastPage() > 1)
            <div class="pagination">
                @if ($products->onFirstPage())
                <span class="pagination__item pagination__item--arrow">‹</span>
                @else
                <a href="{{ $products->previousPageUrl() }}" class="pagination__item pagination__item--arrow">‹</a>
                @endif

                @for ($page = 1; $page <= $products->lastPage(); $page++)
                    @if ($page == $products->currentPage())
                    <span class="pagination__item pagination__item--active">{{ $page }}</span>
                    @else
                    <a href="{{ $products->url($page) }}" class="pagination__item">{{ $page }}</a>
                    @endif
                    @endfor

                    @if ($products->hasMorePages())
                    <a href="{{ $products->nextPageUrl() }}" class="pagination__item pagination__item--arrow">›</a>
                    @else
                    <span class="pagination__item pagination__item--arrow">›</span>
                    @endif
            </div>
            @endif
        </div>
    </div>
</div>
@endsection