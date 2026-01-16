@extends('layout')
@section('title', ' بيانات الاعضاءالاداريين')
@section('content')
<body>
    <div class="col-sm-11 mx-auto">
      <a href="{{route('adminstrative-members.create')}}">
        <div
          class="fixed bottom-9 right-9 w-20 h-20 bg-[#1694CA] flex justify-center items-center text-white text-[80px] rounded-full hover:bg-black hover:text-[#1694ca] hover:font-bold"
        >
          <div class="mb-4">+</div>
        </div>
      </a>
      <div class="row mx-auto space-y-5 flex justify-between">
        <div class="col-md-11 mt-10 mx-auto">
          <div class="flex justify-center">
            <img
              src="./images/IMG_20240315_231639_994-removebg-preview 1.png"
              alt=""
            />
          </div>
          <div>
            <h1 class="text-[#1694CA] text-xl font-bold text-end mb-5">
              بيانات الاعضاءالاداريين
            </h1>
          </div>
          <div class="mx-auto w-full py-4 overflow-x-auto pb-5">
            <table
              class="w-full mx-auto border overflow-hidden h-full bg-white"
            >
            <tr>
                <td class="px-6 py-4 text-center text-lg text-black font-bold">
                  المسمى الوظيفي
                </td>
                <td class="px-6 py-4 text-center text-lg text-black font-bold">
                  الوحدة الادارية
                </td>
                <td class="px-6 py-4 text-center text-lg text-black font-bold">
                  حالة الموظف
                </td>
                <td class="px-6 py-4 text-center text-lg text-black font-bold">
                  البريد الالكتروني
                </td>
                <td class="px-6 py-4 text-center text-lg text-black font-bold">
                  رقم الهاتف
                </td>
                <td class="px-6 py-4 text-center text-lg text-black font-bold">
                  اسم الموظف
                </td>
                <td class="px-6 py-4 text-center text-lg text-black font-bold">
                  رقم الموظف
                </td>
            </tr>
            @foreach($adminstrativeMembers as $adminstrativeMember)
              <tr>
                <td
                  class="flex justify-center gap-3 px-6 py-4 text-sm text-black font-semibold"
                >
                <a href="{{route('adminstrative-members.edit', $adminstrativeMember->employee->user->id)}}">
                    <i
                     class="fas fa-pencil-alt"
                     style="font-size: 20px; color: #1694ca"
                    ></i>
                  </a>
                  {{$adminstrativeMember->job_title}}
                </td>
                <td class="px-6 py-4 text-center text-sm font-semibold">
                    {{$adminstrativeMember->unit}} 
                </td>
                <td class="text-center gap-3 px-6 py-4 text-sm text-black font-semibold">
                    {{$adminstrativeMember->employee->status}} 
                </td>
                <td class="px-6 py-4 text-center text-sm font-semibold">
                    {{$adminstrativeMember->employee->email}}
                </td>
                <td class="px-6 py-4 text-center text-sm font-semibold">
                    {{$adminstrativeMember->employee->phone}}
                </td>
                <td class="px-6 py-4 text-center text-sm font-semibold">
                    {{$adminstrativeMember->employee->name}} 
                </td>
                <td class="px-6 py-4 text-center text-sm font-semibold">
                    {{$adminstrativeMember->employee->number}}
                </td>
              </tr>
              @endforeach
            </table>
            @if(count($adminstrativeMembers) ==0) 
                <div class="text-center">لا يوجد موظفين اداريين </div>
            @endif 
          </div>
        </div>
        <div class="col-md-1">
          <button
            type="button"
            id="sidebar-toggle"

            class="bg-[#1694ca] text-white flex justify-center px-5 w-full py-4 rounded-full hover:bg-black hover:text-[#1694ca] hover:text-lg hover:font-bold"
          >
            الخيارات
          </button>
          <div id="sidebar" class="sidebar">
            <ul class="space-y-5 flex-col ">
              <li class="text-center text-lg font-bold !rounded-full mt-16">
              <a href="{{route('faculty-members.index')}}">بيانات الاعضاء</a>
              </li>
              <li class="text-center text-lg font-bold !rounded-full">
                <a href="{{route('adminstrative-members.index')}}">بيانات الاداريات</a>
              </li>
              <li class="text-center text-lg font-bold !rounded-full">
                <a href="{{route('adminstrative-members.create')}}"> اضافة بيانات الاداريات</a>
              </li>
              <li class="text-center text-lg font-bold !rounded-full">
                <a href="{{route('faculty-members.create')}}"> اضافة بيانات الاعضاء</a>
              </li>
              <li class="text-center text-lg font-bold !rounded-full">
                <a href="{{route('logout')}}"> تسجيل الخروج</a>
              </li>
            </ul>
          </div>
        </div>
      </div>
    </div>
    <script>
      var sidebar = document.getElementById("sidebar");
      var toggleButton = document.getElementById("sidebar-toggle");

      toggleButton.addEventListener("click", function () {
        sidebar.classList.toggle("sidebar-open");
      });
    </script>
  </body>
@endsection
