@extends('layout')
@section('title', 'اضافة عضو اداري')
@section('content')
    <div class="col-lg-11 mx-auto my-10 max-lg:flex-col max-lg:space-y-5">
        <a href="{{route('adminstrative-members.index')}}">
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
          <h1 class="text-2xl font-semibold text-end text-[#1694CA]">اضافة عضو اداري</h1>
        </div>
        <div class="col-md-7 mx-auto mt-5">
          <form method="POST" action="{{route('adminstrative-members.store')}}">
              @method('POST')
              @csrf
            <div class="col-md-11 mt-2">
              <input
                type="text"
                placeholder=" رقم الموظف"
                name="number"
                value="{{old('number')}}"
                required
                class="px-2 py-3 border-2 w-full rounded-xl text-end"
                class="@error('number') is-invalid @enderror"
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
                value="{{old('name')}}"
                required
                class="px-2 py-3 border-2 w-full rounded-xl text-end"
                class="@error('name') is-invalid @enderror"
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
                value="{{old('phone')}}"
                required
                class="px-2 py-3 border-2 w-full rounded-xl text-end"
                class="@error('phone') is-invalid @enderror"
              />
                @error('phone')
                  <div class="alert alert-danger">{{ $message }}</div>
                @enderror
            </div>
            <div class="col-md-11 mt-2">
              <input
                type="email"
                placeholder=" ايميل الموظف"
                name="email"
                value="{{old('email')}}"
                required
                class="px-2 py-3 border-2 w-full rounded-xl text-end"
                class="@error('email') is-invalid @enderror"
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
                required
                class="px-2 py-3 border-2 w-full rounded-xl text-end"
                id="id_password"
                class="@error('password') is-invalid @enderror"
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
                value="{{old('status')}}"
                required
                class="px-2 py-3 border-2 w-full rounded-xl text-end"
                class="@error('status') is-invalid @enderror"
              />
                @error('status')
                  <div class="alert alert-danger">{{ $message }}</div>
                @enderror
            </div>
            <div class="col-md-11 mt-2 flex justify-between">
                <div class="col-md-5 mt-2">
                <input
                    type="text"
                    placeholder="  المسمى الوظيفي"
                    name="job_title"
                    value="{{old('job_title')}}"
                    required
                    class="px-2 py-3 border-2 w-full rounded-xl text-end"
                    class="@error('job_title') is-invalid @enderror"
                />
                    @error('job_title')
                    <div class="alert alert-danger">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-5 mt-2">
                    <input
                    type="text"
                    placeholder="  الوحدة الادارية"
                    name="unit"
                    value="{{old('unit')}}"
                    required
                    class="px-2 py-3 border-2 w-full rounded-xl text-end"
                    class="@error('unit') is-invalid @enderror"
                    />
                    @error('unit')
                    <div class="alert alert-danger">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            <div class="col-md-11 mt-2">
                <button
                  type="submit"
                  class="w-full rounded-xl bg-[#1694CA] text-white text-center py-3 mt-3 mb-5 font-semibold"
                >
                  اضافة
                </button>
            </div>
          </form>
        </div>
      </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script src="./js/web.js"></script>
    <script>
      const togglePassword = document.querySelector("#togglePassword");
      const password = document.querySelector("#id_password");

      togglePassword.addEventListener("click", function (e) {
        // toggle the type attribute
        const type =
          password.getAttribute("type") === "password" ? "text" : "password";
        password.setAttribute("type", type);
        // toggle the eye slash icon
        this.classList.toggle("fa-eye-slash");
      });
    </script>

@endsection
