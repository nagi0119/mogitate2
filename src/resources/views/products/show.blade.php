@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('css/show.css') }}">
@endsection

@section('content')
<div class="detail-content">
    <div class="detail-content__inner">
        <div class="detail-content__breadcrumb">
            <a href="/products" class="detail-content__breadcrumb-link">商品一覧</a>
            <span class="detail-content__breadcrumb-separator">></span>
            <span class="detail-content__breadcrumb-current">{{ $product->name }}</span>
        </div>

        <div class="detail-form">
            <div class="detail-form__top">
                <div class="detail-form__image-area">
                    <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="detail-form__image">
                </div>

                <div class="detail-form__info-area">
                    <div class="detail-form__group">
                        <label class="detail-form__label">商品名</label>
                        <p class="detail-form__text">{{ $product->name }}</p>
                    </div>

                    <div class="detail-form__group">
                        <label class="detail-form__label">値段</label>
                        <p class="detail-form__text">¥{{ number_format($product->price) }}</p>
                    </div>

                    <div class="detail-form__group">
                        <label class="detail-form__label">季節</label>
                        <p class="detail-form__text">
                            {{ $product->seasons->pluck('name')->implode('、') }}
                        </p>
                    </div>
                </div>
            </div>

            <div class="detail-form__bottom">
                <div class="detail-form__group">
                    <label class="detail-form__label">商品説明</label>
                    <p class="detail-form__text detail-form__text--description">{{ $product->description }}</p>
                </div>
            </div>

            <div class="detail-form__button-group">
                <a href="/products" class="detail-form__back-button">戻る</a>
                <a href="/products/{{ $product->id }}/update" class="detail-form__update-button">変更する</a>
            </div>
        </div>

        <form action="/products/{{ $product->id }}/delete" method="post" class="detail-form__delete-form">
            @csrf
            <button type="submit" class="detail-form__delete-button">🗑</button>
        </form>
    </div>
</div>
@endsection