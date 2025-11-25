<x-layout>
  <div class="h-screen flex gap-20">
    <div>
      <img src="{{ asset('storage/cover/Intersect.png') }}" class="w-[700px] h-[944px]">
    </div>

    <div class="flex flex-col justify-between  w-[462px] h-[944px]">

      <div class="flex-1 flex flex-col justify-center gap-14">
        <div class="flex items-center justify-between gap-4">
          <div>
            <h1 class="text-4xl font-bold">Welcome Back!</h1>
            <p>Please enter your details</p>
          </div>
          <img src="{{ asset('storage/icons/Group.png') }}" alt="">
        </div>

        <form class="flex flex-col gap-6" action="/login" method="post">
          @csrf
          <input class="h-[78px] bg-[#F6F8FA] px-6 py-[27px] rounded-[14px]" type="email" id="email" name="email"
            placeholder="E-mail">
          <input class="h-[70px] bg-[#F6F8FA] px-6 py-[27px] rounded-[14px]" type="password" id="password"
            name="password" placeholder="Password">
          <button class="bg-[#499AF9] px-6 py-[27px] rounded-[14px] text-white font-bold">LOG IN</button>
        </form>
      </div>

      <div class="flex justify-center gap-[17px]">
        <button>English</button>
        <button>ქართული</button>
      </div>
    </div>
  </div>
</x-layout>