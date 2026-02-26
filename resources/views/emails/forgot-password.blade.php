<div style="border:3px solid green; padding:15px; background-color: lightgreen" class="container">
    <h3>Xin chào {{ $customer->name }}</h3>
    <p>
        Lorem ipsum dolor sit amet consectetur adipisicing elit. Et eius possimus expedita incidunt ut deleniti sunt
        saepe nesciunt omnis, neque eveniet rem illo fugit ratione minima provident. Reiciendis, laudantium consequatur.
    </p>
    <a name="" id="" class="btn btn-primary" href="{{ route('account.reset_password', $token) }}" role="button">Bấm
        vào đây để lấy lại mật khẩu</a>
</div>