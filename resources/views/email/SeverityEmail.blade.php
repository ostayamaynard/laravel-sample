<!DOCTYPE html>
<html>
<head>
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<style>
.thanks_letter {
  background: #2e2f30;padding: 10px 10px 10px 25px;color: #fff;margin:0;font-size:20px
}
</style>
</head>
<body>
<div style="padding-bottom: 40px">
  <div style="padding:10px;text-align:center">
    <div style="max-width: 600px;margin:auto">
      <div>
       (Insert image here)
      </div>
    </div>
  </div>

<div style="margin: 0 15px">
<div style="background: #fff;box-shadow: 1px 1px 5px #333333;max-width: 600px;margin:auto;border-radius: 20px;overflow: hidden;">
<div style="font-size: 0;">
  <p class="thanks_letter">Centralized Error Severity Alert</p>
</div>
<div style="word-break: break-word;padding: 25px;box-sizing: border-box;">
  {{-- <p style="font-size: 20px;font-family:'Hiragino Mincho Pro','Yu Mincho',serif;">{{ $email }}</p> --}}

  <p>This email is to notify you that there is/are logs with severity level of {{ $new_arr }}<br>

  <hr>
  <div style="border: solid 2px #4c4e50;background: #aaaaaa;padding: 10px">
    Message : {{ $log['message'] }}<br>
    Category ： {{ $log['category'] }}<br>
    Client ： {{ $log['client'] }}<br>
    Url ： {{ $log['client_url'] }}
  </div>
  <br>
</div>
<footer style="background:#2e2f30;padding: 25px;color: #fff;">
    <p>
    </p>
</footer>
</div>
</div>
</body>
</html>
