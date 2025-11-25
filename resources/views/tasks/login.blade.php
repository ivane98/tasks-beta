<x-layout>
  <div class="h-screen flex gap-20">
    <div>
      <img src="{{ asset('storage/cover/Intersect.png') }}" class="w-[700px] h-[944px]">
    </div>

    <div class="flex flex-col justify-between  w-[462px] h-[944px]">

      <div class="flex-1 flex flex-col justify-center gap-14">
        <div class="flex items-center justify-between gap-4">
          <div>
            <h1 class="text-[32px] font-bold ">Welcome Back!</h1>
            <p class="text-[#6A737D] text-[16px]">Please enter your details</p>
          </div>
          <img src="{{ asset('storage/icons/Group.png') }}" alt="">
        </div>

        <form class="flex flex-col gap-6" action="/login" method="post">
          @csrf
          <input class="h-[78px] bg-[#F6F8FA] px-6 py-[27px] rounded-[14px]
         border-2 border-transparent
         active:border-blue-500 focus:border-[#499AF9]
         focus:outline-none" type='text' id="email" name="email" placeholder="E-mail" />
          @error('email')
          <p class="text-red-500 text-sm ml-6 -mt-4">{{ $message }}</p>
          @enderror

          <div class="relative">
            <input id="password" type="password" placeholder="Write your password" name="password" class="h-[70px] w-full bg-[#F6F8FA] px-6 pr-12 pt-6 pb-4 py-[27px] rounded-[14px]
               border-2 border-transparent focus:border-blue-500 focus:outline-none">

            @error('password')
            <p class="text-red-500 text-sm ml-6 ">{{ $message }}</p>
            @enderror

            <!-- Your eye icon -->
            <button type="button" onclick="togglePassword()" class="absolute right-4 top-1/2 -translate-y-1/2">
              <img id="eyeIcon" src="{{ asset('storage/icons/eye.png') }}" class="w-6 h-6 opacity-70 cursor-pointer">
            </button>

            <span class="absolute left-6.5 top-2 text-[#2F363D] text-[12px]">
              Password
            </span>
          </div>
          <button class="bg-[#499AF9] px-6 py-[27px] rounded-[14px] text-white font-bold">LOG IN</button>
        </form>
      </div>

      <div class="flex justify-center gap-[17px]">
        <button class="text-[#2F363D] bg-[#F6F8FA] h-10 w-[78px] rounded-[10px]">English</button>
        <button>ქართული</button>
      </div>
    </div>
  </div>
</x-layout>

<script>
  function togglePassword() {
    const input = document.getElementById("password");
    const eyeOpen = document.getElementById("eyeOpen");
    const eyeClosed = document.getElementById("eyeClosed");

    if (input.type === "password") {
      input.type = "text";
      eyeOpen.classList.remove("hidden");
      eyeClosed.classList.add("hidden");
    } else {
      input.type = "password";
      eyeOpen.classList.add("hidden");
      eyeClosed.classList.remove("hidden");
    }
  }
</script>