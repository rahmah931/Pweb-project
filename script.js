function home(){
    document.getElementById("isi").innerHTML = `
        <img src="profil.jpeg" class="profil-img">

        <h2>Selamat Datang di Website Portofolio Saya</h2>

        <p>
        Halo! Saya Rahmah, mahasiswa yang sedang belajar di bidang teknologi dan pemrograman.
        </p>

        <p>
        Saya memiliki ketertarikan pada desain, coding, dan pengembangan website sederhana.
        </p>

        <p>
        Website ini berisi informasi tentang diri saya, dan kemampuan yang saya miliki.
        </p>
    `;
}

function tentang(){
    document.getElementById("isi").innerHTML = `
       <img src="profil.jpeg" class="profil-img">

        <h2>Tentang Saya</h2>

        <p>
        Saya adalah mahasiswa yang memiliki minat dalam dunia teknologi.
        
        <p>
        Terutama pemrograman dan desain website.
        </p>

        <p>
        Saya senang mempelajari hal baru dan terus mengembangkan kemampuan di bidang IT.
        </p>

        <hr>

        <h3>Skill / Kemampuan</h3>
        <p>Kemampuan yang Saya Miliki:</p>

        <ul style="text-align:left; display:inline-block;">
            <li>HTML Dasar</li>
            <li>CSS Dasar</li>
            <li>C++ Dasar</li>
            <li>Microsoft Word</li>
            <li>Microsoft PowerPoint</li>
            <li>Canva Design</li>
            <li>Editing Dasar</li>
        </ul>
    `;
}

function kontak(){
    document.getElementById("isi").innerHTML = `
        <h2>Kontak</h2>
        <p>Email: sitinurrahmah0877@gmail.com</p>
        <p>No HP: 085875915661</p>
        <p>Instagram: @strahmah</p>

        <button onclick="pesan()">Klik Disini</button>
    `;
}

function pesan(){
    alert("Terima kasih sudah mengunjungi profil saya");
}