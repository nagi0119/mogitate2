@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('css/register.css') }}">
@endsection

@section('content')
<div class="register-content">
    <div class="register-content__inner">
        <h2 class="register-content__title">商品登録</h2>

        <form action="/products/register" method="post" enctype="multipart/form-data" class="register-form">
            @csrf

            <div class="register-form__group">
                <label class="register-form__label">
                    商品名
                    <span class="register-form__required">必須</span>
                </label>
                <input type="text" name="name" class="register-form__input" placeholder="商品名を入力" value="{{ old('name') }}">
                @error('name')
                <p class="register-form__error-message">{{ $message }}</p>
                @enderror
            </div>

            <div class="register-form__group">
                <label class="register-form__label">
                    値段
                    <span class="register-form__required">必須</span>
                </label>
                <input type="text" name="price" class="register-form__input" placeholder="値段を入力" value="{{ old('price') }}">
                @error('price')
                <p class="register-form__error-message">{{ $message }}</p>
                @enderror
            </div>

            <div class="register-form__group">
                <label class="register-form__label">
                    商品画像
                    <span class="register-form__required">必須</span>
                </label>

                <label for="image" class="register-form__file-button">ファイルを選択</label>
                <input type="file" name="image" id="image" class="register-form__file">

                @error('image')
                <p class="register-form__error-message">{{ $message }}</p>
                @enderror
            </div>

            <div class="register-form__group">
                <label class="register-form__label">
                    季節
                    <span class="register-form__required">必須</span>
                    <span class="register-form__note">複数選択可</span>
                </label>

                <div class="register-form__checkbox-group">
                    @foreach ($seasons as $season)
                    <label class="register-form__checkbox-label">
                        <input
                            type="checkbox"
                            name="season[]"
                            value="{{ $season->id }}"
                            class="register-form__checkbox-input"
                            {{ is_array(old('season')) && in_array($season->id, old('season')) ? 'checked' : '' }}>
                        <span class="register-form__custom-circle"></span>
                        <span class="register-form__checkbox-text">{{ $season->name }}</span>
                    </label>
                    @endforeach
                </div>

                @error('season')
                <p class="register-form__error-message">{{ $message }}</p>
                @enderror
            </div>

            <div class="register-form__group">
                <label class="register-form__label">
                    商品説明
                    <span class="register-form__required">必須</span>
                </label>
                <textarea name="description" class="register-form__textarea" placeholder="商品の説明を入力">{{ old('description') }}</textarea>
                @error('description')
                <p class="register-form__error-message">{{ $message }}</p>
                @enderror
            </div>

            <div class="register-form__button-group">
                <a href="/products" class="register-form__back-button">戻る</a>
                <button type="submit" class="register-form__submit-button">登録</button>
            </div>
        </form>
    </div>
</div>
@endsection