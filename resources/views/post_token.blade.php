<!doctype html>
<html>
  <head><meta charset="utf-8"><title>SSO</title></head>
  <body>
    <script>
      (async () => {
        const callback = @json($callback); // ex: http://localhost:3001/sso/callback
        const token    = @json($token);
        const redirect = @json($redirect); // ex: http://localhost:3000/dashboard

        try {
          const res = await fetch(callback, {
            method: 'POST',
            credentials: 'include',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ token })
          });
          // jika Express set cookie sukses, res.ok === true
        } catch (e) {
          // boleh tampilkan alert jika mau
          // alert('SSO error: ' + e.message);
        } finally {
          // ✅ SELESAI → KEMBALIKAN USER KE REACT (BUKAN ke Laravel)
          window.location.replace(redirect);
        }
      })();
    </script>
  </body>
</html>
