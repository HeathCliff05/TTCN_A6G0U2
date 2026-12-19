@if(session('success')) <div class="ui-alert ui-alert--success" role="status">{{ session('success') }}</div> @endif
@if(session('error')) <div class="ui-alert" role="alert">{{ session('error') }}</div> @endif
@if($errors->any())
<div class="ui-alert" role="alert"><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
@endif
