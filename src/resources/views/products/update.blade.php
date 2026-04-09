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
            <a href="/products/detail/{{ $product->id }}" class="detail-content__breadcrumb-link">{{ $product->name }}</a>
            <span class="detail-content__breadcrumb-separator">></span>
            <span class="detail-content__breadcrumb-current">商品更新</span>
        </div>

        <form action="/products/{{ $product->id }}/update" method="post" enctype="multipart/form-data" class="detail-form">
            @csrf

            <div class="detail-form__top">
                <div class="detail-form__image-area">
                    <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="detail-form__image">

                    <div class="detail-form__file-area">
                        <label for="image" class="detail-form__file-button">ファイルを選択</label>
                        <input type="file" name="image" id="image" class="detail-form__file">
                        <span class="detail-form__file-name">{{ $product->image }}</span>
                    </div>

                    @error('image')
                    <p class="detail-form__error-message">{{ $message }}</p>
                    @enderror
                </div>

                <div class="detail-form__info-area">
                    <div class="detail-form__group">
                        <label class="detail-form__label">商品名</label>
                        <input type="text" name="name" value="{{ old('name', $product->name) }}" class="detail-form__input">
                        @error('name')
                        <p class="detail-form__error-message">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="detail-form__group">
                        <label class="detail-form__label">値段</label>
                        <input type="text" name="price" value="{{ old('price', $product->price) }}" class="detail-form__input">
                        @error('price')
                        <p class="detail-form__error-message">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="detail-form__group">
                        <label class="detail-form__label">季節</label>
                        @php
                        $selectedSeasons = old('season', $product->seasons->pluck('id')->toArray());
                        @endphp
                        <div class="detail-form__season-group">
                            @foreach ($seasons as $season)
                            <label class="detail-form__season-label">
                                <input
                                    type="checkbox"
                                    name="season[]"
                                    value="{{ $season->id }}"
                                    {{ in_array($season->id, $selectedSeasons) ? 'checked' : '' }}
                                    class="detail-form__season-input">
                                <span class="detail-form__custom-circle"></span>
                                <span class="detail-form__season-text">{{ $season->name }}</span>
                            </label>
                            @endforeach
                        </div>
                        @error('season')
                        <p class="detail-form__error-message">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="detail-form__bottom">
                <div class="detail-form__group">
                    <label class="detail-form__label">商品説明</label>
                    <textarea name="description" class="detail-form__textarea">{{ old('description', $product->description) }}</textarea>
                    @error('description')
                    <p class="detail-form__error-message">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="detail-form__button-group">
                <a href="/products/detail/{{ $product->id }}" class="detail-form__back-button">戻る</a>
                <button type="submit" class="detail-form__update-button">変更を保存</button>
            </div>
        </form>

        <form action="/products/{{ $product->id }}/delete" method="post" class="detail-form__delete-form">
            @csrf
            <button type="submit" class="detail-form__delete-button">🗑</button>
        </form>
    </div>
</div>
@endsection