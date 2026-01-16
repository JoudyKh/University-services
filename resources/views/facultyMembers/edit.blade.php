@extends('layout')
@section('title', 'تعديل العضو')
@section('content')
    <div class="col-lg-11 mx-auto my-10 max-lg:flex-col max-lg:space-y-5">
      <a href="{{route('faculty-members.index')}}">
        <div
          class="fixed bottom-9 right-9 w-20 h-20 bg-[#1694CA] flex justify-center items-center text-white font-bold rounded-full"
        >
          <div class="">تراجع</div>
        </div>
      </a>
      <div class="row mx-auto">
        <div class="col-md-11 mx-auto">
          <div class="flex justify-center">
            <img
              src="{{ asset('images/IMG_20240315_231639_994-removebg-preview 1.png') }}"
              alt=""
            />
          </div>
          <h1 class="text-2xl font-semibold text-end text-[#1694CA]"> تعديل العضو</h1>
        </div>
        <div class="col-md-7 mx-auto mt-5">
          <form method="post" action="{{route('faculty-members.update', $user->id)}}">
              @method('PUT')
              @csrf
            <div class="col-md-11 mt-2">
            <input
                type="text"
                placeholder=" رقم الموظف"
                name="number"
                value="{{$user->employee->number}}"
                class="px-2 py-3 border-2 w-full rounded-xl text-end @error('number') is-invalid @enderror"
              />
                @error('number')
                  <div class="alert alert-danger">{{ $message }}</div>
                @enderror
            </div>
            <div class="col-md-11 mt-2">
              <input
                type="text"
                placeholder=" اسم الموظف"
                name="name"
                value="{{$user->employee->name}}"
                class="px-2 py-3 border-2 w-full rounded-xl text-end @error('name') is-invalid @enderror"
              />
                @error('name')
                  <div class="alert alert-danger">{{ $message }}</div>
                @enderror
            </div>
            <div class="col-md-11 mt-2">
              <input
                type="text"
                placeholder=" رقم الهاتف"
                name="phone"
                value="{{$user->employee->phone}}"
                class="px-2 py-3 border-2 w-full rounded-xl text-end @error('number') is-invalid @enderror"
              />
                @error('phone')
                  <div class="alert alert-danger">{{ $message }}</div>
                @enderror
            </div>
            <div class="col-md-11 mt-2">
              <input
                type="email"
                placeholder="   ايميل الموظف"
                name="email"
                value="{{$user->employee->email}}"
                class="px-2 py-3 border-2 w-full rounded-xl text-end @error('number') is-invalid @enderror"
              />
                @error('email')
                  <div class="alert alert-danger">{{ $message }}</div>
                @enderror
            </div>
            <div class="col-md-11 mt-2">
              <input
            
                type="password"
                placeholder="كلمة المرور"
                name="password"
                onchange="togglePasswordField()"
                class="px-2 py-3 border-2 w-full rounded-xl text-end @error('number') is-invalid @enderror"
                id="id_password"
              />
                @error('password')
                  <div class="alert alert-danger">{{ $message }}</div>
                @enderror
            </div>
            <div class="col-md-11 mt-2">
              <input
                type="text"
                placeholder=" حالة الموظف"
                name="status"
                value="{{$user->employee->status}}"
                class="px-2 py-3 border-2 w-full rounded-xl text-end @error('number') is-invalid @enderror"
              />
                @error('status')
                  <div class="alert alert-danger">{{ $message }}</div>
                @enderror
            </div>
            <div class="col-md-11 mt-2">
                <button
                  type="submit"
                  class="w-full rounded-xl bg-[#1694CA] text-white text-center py-3 mt-3 mb-5 font-semibold"
                >
                  حفظ
                </button>
            </div>
          </form>
        </div>
      </div>
    </div>
    <script>
      function togglePasswordField()
      {
        var passwordField = document.getElementById("id_password");

        if (passwordField.value === '') {
          passwordField.value = 'defaultPassword';
        }
      }
    </script>

@endsection