@if ($errors->any())
    <div class="form-errors" role="alert" aria-labelledby="form-errors-title">
        <strong id="form-errors-title">A few details need your attention.</strong>
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
