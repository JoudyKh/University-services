<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <link rel="icon" href="./images/IMG_20240315_231639_994-removebg-preview 1.png" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="stylesheet" href="./Css/Grid-system.css" />
    <script src="https://cdn.tailwindcss.com"></script>
   
    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.13.0/css/all.min.css"
    />
    <link rel="stylesheet" href="./Css/style.css" />
    
    <link rel="stylesheet" href="path/to/font-awesome.css" />
    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css"
    />
    <title>Index</title>
  </head>
  <body>
    <div class="col-md-11 mx-auto mt-10">
      <div class="row mx-auto flex justify-between">
        <div class="col-md-5">
          <img src="./images//Rectangle 33.png" alt="" class="max-md:w-full max-md:h-[300px]" />
        </div>
        <div class="col-md-7 flex-col my-auto space-y-4">
          <form method="POST" action="/login">
            @method('POST')
            @csrf
            <div class="flex justify-center">
              <img
                src="./images/IMG_20240315_231639_994-removebg-preview 1.png"
                alt=""
              />
            </div>
            <div>
              <h1 class="text-[#1694CA] text-xl font-bold text-end mb-5">
                قسم المدير
              </h1>
            </div>
            <div class="mt-4">
              <input
                type="text"
                placeholder="اسم الموظف"
                name="username"
                autoComplete="off"
                class="px-2 py-3 border-2 w-full rounded-xl text-end bg-gray-100 @error('username') is-invalid @enderror"
              />
              @error('username')
                <div class="alert alert-danger">{{ $message }}</div>
              @enderror

              <br>
            </div>

            <div class="mt-4">
              <input
                type="password"
                placeholder="كلمة المرور"
                name="password"
                autoComplete="off"
                class="px-3 py-3 border-2 w-full rounded-xl bg-gray-100 text-end @error('password') is-invalid @enderror"
                id="id_password"
              />
              @error('password')
                <div class="alert alert-danger">{{ $message }}</div>
              @enderror
 
     
            </div>
            <div class="mt-2">
                <button
                  type="submit"
                  class="w-full rounded-xl bg-blue-400 text-white text-center py-3 mt-3 mb-5 font-semibold"
                >
                  تسجيل دخول
                </button>
              </a>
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
  </body>
</html>
