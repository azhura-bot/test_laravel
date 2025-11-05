<!doctype html>
<html>
  <head><meta charset="utf-8"><title>SSO Bridge</title></head>
  <body>
    <!-- Wajib absolute URL ke Express -->
    <form id="bridge" method="POST" action="{{ $callback }}">
      <input type="hidden" name="token" value="{{ $token }}">
      <input type="hidden" name="redirect" value="{{ $redirect }}">
    </form>

    <noscript>
      <p>SSO membutuhkan JavaScript. Klik tombol di bawah untuk lanjut.</p>
      <button type="submit" form="bridge">Lanjutkan</button>
    </noscript>

    <script>
      document.getElementById('bridge').submit();
    </script>
  </body>
</html>
