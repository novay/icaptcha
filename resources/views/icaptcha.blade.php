<div class="flex items-center space-x-2 icaptcha-container">
    <img src="{{ route('icaptcha.image', ['config' => $config_encoded_string]) }}" 
         alt="Kode Keamanan" 
         id="icaptcha-img-{{ $uniqueId }}" 
         class="icaptcha-img-tag">
    
    <button type="button" onclick="refreshIcaptcha('{{ $uniqueId }}')" style="cursor: pointer;" class="icaptcha-refresh-button">
        ↻
    </button>
</div>

<script>
    function refreshIcaptcha(id) {
        let img = document.getElementById('icaptcha-img-' + id);
        let currentSrc = img.src.split('?')[0]; 
        let finalRefreshUrl = currentSrc.replace('icaptcha', 'icaptcha/refresh'); 

        fetch(finalRefreshUrl)
            .then(response => response.text())
            .then(data => {
                img.src = data;
            })
            .catch(error => console.error('Gagal me-refresh Captcha:', error));
    }
</script>