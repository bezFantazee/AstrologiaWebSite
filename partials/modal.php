<div id="custom-alert" class="modal-overlay">
    <h2 id ="alert-title" class="modal-title base-title">Ваше предназначение</h2>
    <div class="modal-text base-text">
        <div id="alert-text"></div>
        <div id="go-auth-modal" class="go-auth-modal">
            <svg id = "auth-close-btn" class="auth-modal-close-button" width="14" height="14" viewBox="0 0 548 548" fill="#CE968E" xmlns="http://www.w3.org/2000/svg">
                <path d="M523 25L25 523M25 25L185.071 185.071M274 274L523 523" stroke="#CE968E" stroke-width="50" stroke-linecap="round" stroke-linejoin="round" />
            </svg>
            <?php include __DIR__ . './auth-modal.html';?>
        </div>
    </div>
    <div class="modal-buttons">
        <button class="modal-button button" id="auth-button">Сохранить в профиль</button>
            <svg id="closeBtn" class="modal-close-button" viewBox="0 0 38 30" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M22.3193 0.291748C22.7102 -0.0980685 23.3433 -0.0970523 23.7334 0.293701L37.708 14.2937C38.0971 14.6841 38.0974 15.3156 37.708 15.7058L23.7334 29.7058C23.3435 30.0965 22.7103 30.0972 22.3193 29.7078C21.9286 29.3177 21.9276 28.6846 22.3174 28.2937L34.5879 16.0007L1.00098 16.0251C0.448805 16.0255 0.000571527 15.5773 0 15.0251C-0.00021949 14.4731 0.446969 14.0257 0.999023 14.0251L34.5908 14.0007L22.3174 1.70581C21.9276 1.31491 21.9286 0.681808 22.3193 0.291748Z" fill="#CF968E" />
            </svg>
    </div>

    <script type="module" src="http://localhost:5173/js/auth.js"></script>
</div>