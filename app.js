// =====================================================
// 1. MUSIC DATA & GLOBAL VARIABLES
// =====================================================

// Audio element
const audio = document.getElementById("audioPlayer");

// Lấy tất cả thẻ bài hát
const songCards = document.querySelectorAll(".music-card");

// Chuyển dữ liệu từ HTML thành mảng JavaScript
// Map giúp tránh trùng bài hát nếu bài đó xuất hiện ở nhiều thể loại.
const songs = Array.from(
    new Map(
        Array.from(songCards).map(card => [
            card.dataset.songId,
            {
                id: card.dataset.songId,
                title: card.dataset.title,
                artist: card.dataset.artist,
                audio: card.dataset.audio,
                cover: card.dataset.cover
            }
        ])
    ).values()
);

// Mảng bài hát yêu thích
let favoriteSongs = [];

// Vị trí bài hát đang phát
let currentSongIndex = -1;


// Các phần tử của Player
const playBtn = document.getElementById("playBtn");
const nextBtn = document.querySelector(".bi-skip-end-fill");
const previousBtn = document.querySelector(".bi-skip-start-fill");

const songTitle = document.getElementById("songTitle");
const artistName = document.getElementById("artistName");
const miniCover = document.getElementById("miniCover");

const progressBar = document.getElementById("progressBar");
const currentTime = document.getElementById("currentTime");
const duration = document.getElementById("duration");


// =====================================================
// 2. MUSIC PLAYER
// =====================================================

// 2.1 Chuyển đổi giây thành phút:giây

function formatTime(time) {

    let minutes = Math.floor(time / 60);
    let seconds = Math.floor(time % 60);

    return `${minutes}:${seconds.toString().padStart(2, "0")}`;
}


// 2.2 Nạp bài hát vào Player

function loadSong(index) {

    if (index < 0 || index >= songs.length) return;

    currentSongIndex = index;

    const song = songs[currentSongIndex];

    // Nạp đường dẫn nhạc
    audio.src = song.audio;

    // Cập nhật thông tin Player
    songTitle.textContent = song.title;
    artistName.textContent = song.artist;
    miniCover.src = song.cover;

    // Reset thanh tiến trình
    progressBar.value = 0;
    currentTime.textContent = "0:00";
    duration.textContent = "0:00";

    audio.load();
}


// 2.3 Phát bài hát

function playSong(index) {

    loadSong(index);

    audio.play().catch(error => {
        console.error("Không thể phát nhạc:", error);
    });
}


// 2.4 Phát / Tạm dừng

playBtn.addEventListener("click", function() {

    if (currentSongIndex === -1) {

        if (songs.length > 0) {
            playSong(0);
        }

        return;
    }

    if (audio.paused) {
        audio.play();
    } else {
        audio.pause();
    }

});


// 2.5 Bài tiếp theo

function nextSong() {

    if (songs.length === 0) return;

    currentSongIndex++;

    if (currentSongIndex >= songs.length) {
        currentSongIndex = 0;
    }

    playSong(currentSongIndex);
}


// 2.6 Bài trước

function previousSong() {

    if (songs.length === 0) return;

    currentSongIndex--;

    if (currentSongIndex < 0) {
        currentSongIndex = songs.length - 1;
    }

    playSong(currentSongIndex);
}


// 2.7 Gắn sự kiện Next / Previous

nextBtn.addEventListener("click", nextSong);
previousBtn.addEventListener("click", previousSong);


// 2.8 Click vào bài hát để phát

songCards.forEach(card => {

    card.addEventListener("click", function() {

        const songId = this.dataset.songId;

        const index = songs.findIndex(
            song => song.id === songId
        );

        if (index !== -1) {
            playSong(index);
        }

    });

});


// 2.9 Tự động phát bài tiếp theo khi kết thúc

audio.addEventListener("ended", function() {

    progressBar.value = 0;
    currentTime.textContent = "0:00";

    nextSong();

});


// 2.10 Cập nhật icon Play / Pause

audio.addEventListener("play", function() {
    playBtn.classList.replace("bi-play-fill", "bi-pause-fill");
});

audio.addEventListener("pause", function() {
    playBtn.classList.replace("bi-pause-fill", "bi-play-fill");
});


// 2.11 Lấy thời lượng bài hát

audio.addEventListener("loadedmetadata", function() {

    if (Number.isFinite(audio.duration)) {
        duration.textContent = formatTime(audio.duration);
    }

});


// 2.12 Cập nhật thanh tiến trình

audio.addEventListener("timeupdate", function() {

    if (!audio.duration) return;

    let progress = (audio.currentTime / audio.duration) * 100;

    progressBar.value = progress;

    currentTime.textContent = formatTime(audio.currentTime);

});


// 2.13 Tua nhạc

progressBar.addEventListener("input", function() {

    if (!audio.duration) return;

    let seekTime = (progressBar.value / 100) * audio.duration;

    audio.currentTime = seekTime;

});


// =====================================================
// 3. VOLUME CONTROL
// =====================================================

const volumeBtn = document.getElementById("volumeBtn");
const volumeBar = document.getElementById("volumeBar");

// Âm lượng ban đầu
audio.volume = 1;


// 3.1 Thay đổi âm lượng

volumeBar.addEventListener("input", function() {

    audio.volume = volumeBar.value / 100;

    updateVolumeIcon();

});


// 3.2 Bật / Tắt tiếng

volumeBtn.addEventListener("click", function() {

    audio.muted = !audio.muted;

    updateVolumeIcon();

});


// 3.3 Cập nhật icon âm lượng

function updateVolumeIcon() {

    if (audio.muted || audio.volume === 0) {

        volumeBtn.className = "bi bi-volume-mute-fill";

    } else if (audio.volume < 0.5) {

        volumeBtn.className = "bi bi-volume-down-fill";

    } else {

        volumeBtn.className = "bi bi-volume-up-fill";

    }

}


// =====================================================
// 4. SEARCH SONGS
// =====================================================

function initSearch() {

    const searchInput = document.getElementById("searchInput");
    const clearSearch = document.getElementById("clearSearch");
    const searchBox = document.querySelector(".search-box");

    // Kiểm tra HTML
    if (!searchInput || !clearSearch || !searchBox) {

        console.error(
            "Không tìm thấy searchInput, clearSearch hoặc search-box!"
        );

        return;
    }


    // 4.1 Tạo khu vực chứa kết quả tìm kiếm

    let searchContainer = searchBox.closest(".search-container");

    if (!searchContainer) {

        searchContainer = document.createElement("div");

        searchContainer.className = "search-container";

        searchBox.parentNode.insertBefore(searchContainer, searchBox);

        searchContainer.appendChild(searchBox);

    }


    let searchResults = document.getElementById("searchResults");

    if (!searchResults) {

        searchResults = document.createElement("div");

        searchResults.id = "searchResults";
        searchResults.className = "search-results";

        searchContainer.appendChild(searchResults);

    } else if (searchResults.parentElement !== searchContainer) {

        searchContainer.appendChild(searchResults);

    }


    // Biến kiểm soát tìm kiếm
    let searchTimeout = null;
    let currentSearchNumber = 0;

    clearSearch.style.display = "none";


    // 4.2 Hiển thị kết quả tìm kiếm

    function renderSearchResults(resultSongs) {

        searchResults.replaceChildren();

        searchResults.classList.add("show");

        if (!Array.isArray(resultSongs) || resultSongs.length === 0) {

            const message = document.createElement("p");

            message.className = "search-result-message";
            message.textContent = "Không tìm thấy bài hát nào.";

            searchResults.appendChild(message);

            return;
        }


        resultSongs.forEach(song => {

            const item = document.createElement("div");

            item.className = "search-result-item";


            // Ảnh bìa
            const cover = document.createElement("img");

            cover.src = song.cover_path || "images/default-cover.png";
            cover.alt = song.title;


            // Thông tin bài hát
            const info = document.createElement("div");

            info.className = "search-result-info";

            const title = document.createElement("h4");

            title.textContent = song.title;

            const artist = document.createElement("p");

            artist.textContent = song.artist_name;

            info.append(title, artist);

            item.append(cover, info);


            // Phát bài hát khi click
            item.addEventListener("click", function() {

                playSearchSong(song);

                searchResults.classList.remove("show");

            });


            searchResults.appendChild(item);

        });

    }


    // 4.3 Phát bài hát tìm được

    function playSearchSong(song) {

        let index = songs.findIndex(
            item => String(item.id) === String(song.id)
        );


        // Nếu chưa có trong mảng songs thì thêm vào
        if (index === -1) {

            songs.push({

                id: String(song.id),
                title: song.title,
                artist: song.artist_name,
                audio: song.audio_path,
                cover: song.cover_path

            });

            index = songs.length - 1;

        }

        playSong(index);

    }


    // 4.4 Gửi yêu cầu tìm kiếm đến PHP

    async function searchSongs(keyword, searchNumber) {

        try {

            searchResults.replaceChildren();

            const loading = document.createElement("p");

            loading.className = "search-result-message";
            loading.textContent = "Đang tìm kiếm...";

            searchResults.appendChild(loading);

            searchResults.classList.add("show");


            // Đường dẫn đến search.php
            const url = new URL("search.php", document.baseURI);

            url.searchParams.set("keyword", keyword);

            const response = await fetch(url);


            if (!response.ok) {

                throw new Error(
                    `Máy chủ trả về lỗi HTTP ${response.status}`
                );

            }


            const result = await response.json();


            // Bỏ qua kết quả cũ
            if (searchNumber !== currentSearchNumber) {
                return;
            }


            if (!result.success) {

                throw new Error(
                    result.message || "Tìm kiếm thất bại!"
                );

            }


            renderSearchResults(result.data);

        } catch (error) {

            // Chỉ hiển thị lỗi của lần tìm kiếm mới nhất
            if (searchNumber !== currentSearchNumber) {
                return;
            }

            console.error("Lỗi tìm kiếm:", error);

            searchResults.replaceChildren();

            const message = document.createElement("p");

            message.className = "search-result-message";
            message.textContent = error.message;

            searchResults.appendChild(message);

            searchResults.classList.add("show");

        }

    }


    // 4.5 Xử lý khi nhập từ khóa

    searchInput.addEventListener("input", function() {

        const keyword = searchInput.value.trim();


        // Hiện / Ẩn nút xóa
        clearSearch.style.display =
            keyword !== "" ? "block" : "none";


        clearTimeout(searchTimeout);

        currentSearchNumber++;


        // Nếu từ khóa rỗng thì ẩn kết quả
        if (keyword === "") {

            searchResults.classList.remove("show");

            searchResults.replaceChildren();

            return;

        }


        const searchNumber = currentSearchNumber;


        // Đợi người dùng ngừng nhập 300ms
        searchTimeout = setTimeout(function() {

            searchSongs(keyword, searchNumber);

        }, 300);

    });


    // 4.6 Xóa từ khóa tìm kiếm

    clearSearch.addEventListener("click", function() {

        searchInput.value = "";

        clearSearch.style.display = "none";

        clearTimeout(searchTimeout);

        currentSearchNumber++;

        searchResults.classList.remove("show");

        searchResults.replaceChildren();

        searchInput.focus();

    });


    // 4.7 Nhấn Escape để đóng kết quả

    searchInput.addEventListener("keydown", function(event) {

        if (event.key === "Escape") {

            searchResults.classList.remove("show");

        }

    });

}


// =====================================================
// 5. LIBRARY NAVIGATION
// =====================================================

const libraryItems = document.querySelectorAll(".library-item");

const libraryContents = document.querySelectorAll(".library-content");


libraryItems.forEach(item => {

    item.addEventListener("click", function() {

        const targetId = this.dataset.target;


        // Bỏ active của tất cả button
        libraryItems.forEach(btn => {
            btn.classList.remove("active");
        });


        // Ẩn tất cả nội dung
        libraryContents.forEach(content => {
            content.classList.remove("active");
        });


        // Active button được click
        this.classList.add("active");


        // Hiển thị nội dung tương ứng
        document.getElementById(targetId).classList.add("active");

    });

});


// =====================================================
// 6. FULLSCREEN
// =====================================================

const fullscreenBtn = document.querySelector(".bi-fullscreen");


fullscreenBtn.addEventListener("click", async function() {

    try {

        if (!document.fullscreenElement) {

            await document.documentElement.requestFullscreen();

        } else {

            await document.exitFullscreen();

        }

    } catch (error) {

        console.error(
            "Không thể chuyển chế độ toàn màn hình:",
            error
        );

    }

});


// =====================================================
// 7. PLAYLIST
// =====================================================


// 7.1 API & GLOBAL VARIABLES

const playlistAPI = {

    create: "playlist/create.php",
    delete: "playlist/delete.php",
    addSong: "playlist/add_song.php",
    removeSong: "playlist/remove_song.php",
    getPlaylists: "playlist/get_playlists.php",
    getSongs: "playlist/get_songs.php"

};


// Danh sách playlist lấy từ database
let userPlaylists = [];


// Playlist đang được chọn
let selectedPlaylistId = null;


// Các phần tử HTML
const playlistContainer = document.getElementById("playlists");

const createBtn = document.querySelector(".create-btn");

const playlistModal = document.getElementById("playlistModal");

const playlistName = document.getElementById("playlistName");

const cancelPlaylist = document.getElementById("cancelPlaylist");

const confirmPlaylist = document.getElementById("confirmPlaylist");


// Khu vực hiển thị bài hát trong playlist
let playlistDetail = document.getElementById("playlistDetail");

if (!playlistDetail && playlistContainer) {

    playlistDetail = document.createElement("div");

    playlistDetail.id = "playlistDetail";

    playlistDetail.className = "playlist-detail";

    playlistContainer.insertAdjacentElement(
        "afterend",
        playlistDetail
    );

}


// 7.2 HÀM GỬI REQUEST ĐẾN PHP

async function sendPlaylistRequest(url, data = null, method = "POST") {

    let options = {
        method: method
    };


    if (data !== null) {

        options.body = new URLSearchParams(data);

        options.headers = {
            "Content-Type": "application/x-www-form-urlencoded"
        };

    }


    const response = await fetch(url, options);


    if (!response.ok) {

        throw new Error("Lỗi kết nối đến máy chủ!");

    }


    const result = await response.json();


    if (!result.success) {

        throw new Error(result.message);

    }


    return result;

}


// =====================================================
// 7.3 LOAD & RENDER PLAYLISTS
// =====================================================

// Lấy danh sách playlist từ database

async function loadPlaylists() {

    try {

        const result = await sendPlaylistRequest(
            playlistAPI.getPlaylists,
            null,
            "GET"
        );


        userPlaylists = result.data || [];


        renderPlaylists();

    } catch (error) {

        console.error("Không thể tải playlist:", error);

        userPlaylists = [];


        if (playlistContainer) {

            playlistContainer.innerHTML = `
                <p class="playlist-empty">
                    ${error.message}
                </p>
            `;

        }

    }

}


// Hiển thị danh sách playlist lên sidebar

function renderPlaylists() {

    if (!playlistContainer) return;


    playlistContainer.replaceChildren();


    if (userPlaylists.length === 0) {

        const message = document.createElement("p");

        message.className = "playlist-empty";

        message.textContent = "Chưa có playlist nào.";

        playlistContainer.appendChild(message);

        return;

    }


    userPlaylists.forEach(playlist => {

        const item = document.createElement("div");

        item.className = "library-song playlist-item";

        item.dataset.playlistId = playlist.id;


        // Icon playlist
        const cover = document.createElement("div");

        cover.className = "library-cover playlist-cover";

        const icon = document.createElement("i");

        icon.className = "bi bi-music-note-list";

        cover.appendChild(icon);


        // Thông tin playlist
        const info = document.createElement("div");

        info.className = "playlist-info";

        const name = document.createElement("h4");

        name.textContent = playlist.name;

        const total = document.createElement("p");

        total.textContent =
            `Playlist • ${playlist.total_songs} bài hát`;

        info.append(name, total);


        // Nút xóa playlist
        const deleteBtn = document.createElement("button");

        deleteBtn.className = "delete-playlist-btn";

        deleteBtn.title = "Xóa playlist";

        deleteBtn.innerHTML = `<i class="bi bi-trash"></i>`;


        // Click vào playlist
        info.addEventListener("click", function() {

            loadPlaylistSongs(playlist.id, playlist.name);

        });


        cover.addEventListener("click", function() {

            loadPlaylistSongs(playlist.id, playlist.name);

        });


        // Click xóa playlist
        deleteBtn.addEventListener("click", function(event) {

            event.stopPropagation();

            deletePlaylist(playlist.id, playlist.name);

        });


        item.append(cover, info, deleteBtn);

        playlistContainer.appendChild(item);

    });

}


// =====================================================
// 7.4 CREATE PLAYLIST
// =====================================================

// Mở modal

if (createBtn) {

    createBtn.addEventListener("click", function() {

        playlistModal.style.display = "flex";

        playlistName.focus();

    });

}


// Đóng modal

if (cancelPlaylist) {

    cancelPlaylist.addEventListener("click", function() {

        playlistModal.style.display = "none";

        playlistName.value = "";

    });

}


// Gửi yêu cầu tạo playlist

async function createPlaylist() {

    const name = playlistName.value.trim();


    if (name === "") {

        alert("Vui lòng nhập tên playlist!");

        return;

    }


    try {

        const result = await sendPlaylistRequest(
            playlistAPI.create,
            {
                name: name
            }
        );


        alert(result.message);


        // Đóng modal
        playlistModal.style.display = "none";

        playlistName.value = "";


        // Tải lại danh sách playlist
        await loadPlaylists();

    } catch (error) {

        alert(error.message);

    }

}


// Xác nhận tạo playlist

if (confirmPlaylist) {

    confirmPlaylist.addEventListener("click", createPlaylist);

}


// Nhấn Enter để tạo playlist

if (playlistName) {

    playlistName.addEventListener("keydown", function(event) {

        if (event.key === "Enter") {
            createPlaylist();
        }

    });

}


// =====================================================
// 7.5 DELETE PLAYLIST
// =====================================================

async function deletePlaylist(playlistId, playlistName) {

    const confirmDelete = confirm(
        `Mày có chắc muốn xóa playlist "${playlistName}" không?`
    );


    if (!confirmDelete) return;


    try {

        const result = await sendPlaylistRequest(
            playlistAPI.delete,
            {
                playlist_id: playlistId
            }
        );


        alert(result.message);


        // Nếu đang xem playlist bị xóa
        if (String(selectedPlaylistId) === String(playlistId)) {

            selectedPlaylistId = null;

            playlistDetail.innerHTML = "";

        }


        // Tải lại danh sách
        await loadPlaylists();

    } catch (error) {

        alert(error.message);

    }

}


// =====================================================
// 7.6 VIEW PLAYLIST SONGS
// =====================================================

// Lấy bài hát trong playlist

async function loadPlaylistSongs(playlistId, name) {

    try {

        const result = await sendPlaylistRequest(
            `${playlistAPI.getSongs}?playlist_id=${encodeURIComponent(playlistId)}`,
            null,
            "GET"
        );


        selectedPlaylistId = playlistId;


        renderPlaylistSongs(
            playlistId,
            name,
            result.data || []
        );

    } catch (error) {

        alert(error.message);

    }

}


// Hiển thị bài hát trong playlist

function renderPlaylistSongs(playlistId, name, playlistSongs) {

    if (!playlistDetail) return;


    playlistDetail.replaceChildren();


    // Tiêu đề playlist
    const heading = document.createElement("h3");

    heading.textContent = name;

    playlistDetail.appendChild(heading);


    // Số lượng bài hát
    const count = document.createElement("p");

    count.className = "playlist-song-count";

    count.textContent = `${playlistSongs.length} bài hát`;

    playlistDetail.appendChild(count);


    // Nếu playlist chưa có bài hát
    if (playlistSongs.length === 0) {

        const empty = document.createElement("p");

        empty.textContent = "Playlist này chưa có bài hát nào.";

        empty.className = "playlist-empty";

        playlistDetail.appendChild(empty);

        return;

    }


    // Hiển thị từng bài hát
    playlistSongs.forEach(song => {

        const item = document.createElement("div");

        item.className = "playlist-track";


        // Ảnh bìa
        const cover = document.createElement("img");

        cover.src = song.cover_path || "";

        cover.alt = song.title;

        cover.className = "playlist-track-cover";


        // Thông tin bài hát
        const info = document.createElement("div");

        info.className = "playlist-track-info";

        const title = document.createElement("h4");

        title.textContent = song.title;

        const artist = document.createElement("p");

        artist.textContent = song.artist_name;

        info.append(title, artist);


        // Nút phát
        const playButton = document.createElement("button");

        playButton.className = "playlist-play-btn";

        playButton.innerHTML = `<i class="bi bi-play-fill"></i>`;

        playButton.title = "Phát bài hát";


        // Nút xóa bài hát
        const removeButton = document.createElement("button");

        removeButton.className = "playlist-remove-btn";

        removeButton.innerHTML = `<i class="bi bi-x-lg"></i>`;

        removeButton.title = "Xóa khỏi playlist";


        // Phát bài hát
        playButton.addEventListener("click", function() {

            const index = songs.findIndex(
                item => String(item.id) === String(song.id)
            );

            if (index !== -1) {
                playSong(index);
            }

        });


        // Xóa bài hát khỏi playlist
        removeButton.addEventListener("click", function() {

            removeSongFromPlaylist(
                playlistId,
                song.id,
                name
            );

        });


        item.append(
            cover,
            info,
            playButton,
            removeButton
        );

        playlistDetail.appendChild(item);

    });

}


// =====================================================
// 7.7 ADD SONG TO PLAYLIST
// =====================================================

// Tạo nút thêm bài hát trên mỗi music-card

function addPlaylistButtons() {

    songCards.forEach(card => {

        // Tránh tạo nút trùng lặp
        if (card.querySelector(".add-to-playlist-btn")) return;


        const button = document.createElement("button");

        button.className = "add-to-playlist-btn";

        button.innerHTML = `<i class="bi bi-plus-lg"></i>`;

        button.title = "Thêm vào playlist";


        // Ngăn click nút làm phát bài hát
        button.addEventListener("click", function(event) {

            event.stopPropagation();

            showPlaylistPicker(card.dataset.songId);

        });


        card.appendChild(button);

    });

}


// Hiển thị danh sách lựa chọn playlist

function showPlaylistPicker(songId) {

    if (userPlaylists.length === 0) {

        alert("Mày cần tạo playlist trước đã!");

        return;

    }


    const options = userPlaylists.map((playlist, index) => {

        return `${index + 1}. ${playlist.name}`;

    }).join("\n");


    const choice = prompt(
        `Chọn playlist muốn thêm bài hát:\n\n${options}\n\nNhập số thứ tự playlist:`
    );


    if (choice === null || choice.trim() === "") return;


    const index = Number(choice) - 1;


    if (
        !Number.isInteger(index) ||
        index < 0 ||
        index >= userPlaylists.length
    ) {

        alert("Lựa chọn không hợp lệ!");

        return;

    }


    const playlist = userPlaylists[index];

    addSongToPlaylist(playlist.id, songId);

}


// Gửi yêu cầu thêm bài hát

async function addSongToPlaylist(playlistId, songId) {

    try {

        const result = await sendPlaylistRequest(
            playlistAPI.addSong,
            {
                playlist_id: playlistId,
                song_id: songId
            }
        );


        alert(result.message);


        // Cập nhật số bài hát trên sidebar
        await loadPlaylists();


        // Nếu đang mở playlist vừa thêm bài
        if (String(selectedPlaylistId) === String(playlistId)) {

            const playlist = userPlaylists.find(
                item => String(item.id) === String(playlistId)
            );


            if (playlist) {

                await loadPlaylistSongs(
                    playlistId,
                    playlist.name
                );

            }

        }

    } catch (error) {

        alert(error.message);

    }

}


// =====================================================
// 7.8 REMOVE SONG FROM PLAYLIST
// =====================================================

async function removeSongFromPlaylist(
    playlistId,
    songId,
    playlistName
) {

    const confirmRemove = confirm(
        "Bạn có chắc muốn xóa bài hát này khỏi playlist không?"
    );


    if (!confirmRemove) return;


    try {

        const result = await sendPlaylistRequest(
            playlistAPI.removeSong,
            {
                playlist_id: playlistId,
                song_id: songId
            }
        );


        alert(result.message);


        // Cập nhật số bài hát
        await loadPlaylists();


        // Tải lại nội dung playlist
        await loadPlaylistSongs(playlistId, playlistName);

    } catch (error) {

        alert(error.message);

    }

}


// =====================================================
// 8. FAVORITE SONGS
// =====================================================


// 8.1 API & GLOBAL VARIABLES

const favoriteAPI = {

    add: "favorite/add.php",
    remove: "favorite/remove.php",
    get: "favorite/get.php"

};


// Lưu ID bài hát yêu thích
const favoriteSongIds = new Set();


// Kiểm tra danh sách yêu thích đã tải xong chưa
let favoriteLoaded = false;


// =====================================================
// 8.2 CREATE FAVORITE BUTTONS
// =====================================================

function addFavoriteButtons() {

    document.querySelectorAll(".music-card").forEach(card => {

        // Tránh tạo nút trùng
        if (card.querySelector(".favorite-btn")) return;


        const button = document.createElement("button");

        button.type = "button";

        button.className = "favorite-btn";

        button.innerHTML = `<i class="bi bi-heart"></i>`;


        // Click nút yêu thích
        button.addEventListener("click", async function(event) {

            // Không để click trái tim kích hoạt phát nhạc
            event.stopPropagation();


            // Kiểm tra danh sách yêu thích đã tải xong chưa
            if (!favoriteLoaded) {

                alert("Đang tải danh sách yêu thích, vui lòng chờ!");

                return;

            }


            const songId = card.dataset.songId;

            const isFavorite = favoriteSongIds.has(songId);


            // Xác định API cần gọi
            const url = isFavorite
                ? favoriteAPI.remove
                : favoriteAPI.add;


            try {

                const response = await fetch(url, {

                    method: "POST",

                    headers: {
                        "Content-Type": "application/x-www-form-urlencoded"
                    },

                    body: new URLSearchParams({
                        song_id: songId
                    })

                });


                const result = await response.json();


                if (!response.ok || !result.success) {

                    throw new Error(
                        result.message || "Không thể cập nhật yêu thích"
                    );

                }


                // Cập nhật Set
                if (isFavorite) {

                    favoriteSongIds.delete(songId);

                } else {

                    favoriteSongIds.add(songId);

                }


                // Cập nhật giao diện
                updateFavoriteButton(button, songId);

                // Tải lại danh sách yêu thích để cập nhật sidebar
                await loadFavoriteIds();

            } catch (error) {

                console.error(error);

                alert(error.message);

            }

        });


        card.appendChild(button);


        // Cập nhật trạng thái ban đầu
        updateFavoriteButton(button, card.dataset.songId);

    });

}


// =====================================================
// 8.3 UPDATE FAVORITE BUTTON
// =====================================================

function updateFavoriteButton(button, songId) {

    if (favoriteSongIds.has(songId)) {

        button.innerHTML = `<i class="bi bi-heart-fill"></i>`;

        button.classList.add("active");

    } else {

        button.innerHTML = `<i class="bi bi-heart"></i>`;

        button.classList.remove("active");

    }

}


// =====================================================
// 8.4 LOAD FAVORITE SONGS FROM DATABASE
// =====================================================

async function loadFavoriteIds() {

    try {

        const response = await fetch(favoriteAPI.get);

        const result = await response.json();


        if (!response.ok || !result.success) {

            throw new Error(
                result.message || "Không tải được danh sách yêu thích"
            );

        }
        
        // Lưu toàn bộ danh sách bài hát
        favoriteSongs = result.data;

        // Cập nhật Set chứa ID bài hát yêu thích
        favoriteSongIds.clear();

        result.data.forEach(song => {

            favoriteSongIds.add(String(song.id));

        });


        favoriteLoaded = true;


        // Cập nhật lại tất cả nút trái tim
        document.querySelectorAll(".favorite-btn").forEach(button => {

            const card = button.closest(".music-card");

            if (card) {

                updateFavoriteButton(
                    button,
                    card.dataset.songId
                );

            }

        });

        // Hiển thị danh sách yêu thích
        renderFavoriteSongs();


    } catch (error) {

        console.error("Lỗi tải yêu thích:", error);

        document.getElementById("favoriteSongList").innerHTML = `
            <p class="favorite-empty">
                Không thể tải danh sách yêu thích
            </p>
        `;
    }

}


// =====================================================
// 9. INITIALIZE APPLICATION
// =====================================================

// Khởi tạo chức năng tìm kiếm sau khi HTML sẵn sàng

if (document.readyState === "loading") {

    document.addEventListener("DOMContentLoaded", initSearch);

} else {

    initSearch();

}


// Khởi tạo Playlist

loadPlaylists();

addPlaylistButtons();


// Khởi tạo Favorite Songs

addFavoriteButtons();

loadFavoriteIds();



// Hiển thị bài hát yêu thích ra side bar
function renderFavoriteSongs() {
    const favoriteSongList = document.getElementById("favoriteSongList");

    favoriteSongList.innerHTML = "";

    // Nếu chưa có bài hát yêu thích
    if (favoriteSongs.length === 0) {
        favoriteSongList.innerHTML = `
            <p class="favorite-empty">
                Chưa có bài hát yêu thích
            </p>
        `;
        return;
    }

    favoriteSongs.forEach(song => {
        // Tạo phần tử chứa bài hát
        const track = document.createElement("div");
        track.className = "favorite-track";

        // Ảnh bìa
        const cover = document.createElement("img");
        cover.className = "favorite-track-cover";
        cover.src = song.cover_path;
        cover.alt = song.title;

        // Thông tin bài hát
        const info = document.createElement("div");
        info.className = "favorite-track-info";

        const title = document.createElement("p");
        title.textContent = song.title;

        const artist = document.createElement("span");
        artist.textContent = song.artist_name;

        info.appendChild(title);
        info.appendChild(artist);

        // Nút phát nhạc
        const playButton = document.createElement("button");
        playButton.className = "favorite-play-btn";
        playButton.innerHTML = `<i class="bi bi-play-fill"></i>`;

        playButton.addEventListener("click", function() {
            // Tìm bài hát trong mảng songs
            let index = songs.findIndex(item =>
                String(item.id) === String(song.id)
            );

            // Nếu chưa có thì thêm vào mảng songs
            if (index === -1) {
                songs.push({
                    id: song.id,
                    title: song.title,
                    artist: song.artist_name,
                    audio: song.audio_path,
                    cover: song.cover_path
                });

                index = songs.length - 1;
            }

            playSong(index);
        });

        // Nút xóa khỏi danh sách yêu thích
        const removeButton = document.createElement("button");
        removeButton.className = "favorite-remove-btn";
        removeButton.innerHTML = `<i class="bi bi-x-lg"></i>`;

        removeButton.addEventListener("click", async function() {
            try {
                const response = await fetch(favoriteAPI.remove, {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/x-www-form-urlencoded"
                    },
                    body: new URLSearchParams({
                        song_id: song.id
                    })
                });

                const result = await response.json();

                if (!response.ok || !result.success) {
                    throw new Error(result.message || "Không thể xóa bài hát!");
                }

                // Cập nhật dữ liệu
                favoriteSongIds.delete(String(song.id));

                favoriteSongs = favoriteSongs.filter(item =>
                    String(item.id) !== String(song.id)
                );

                // Cập nhật giao diện
                renderFavoriteSongs();

                // Cập nhật lại trái tim ở danh sách bài hát
                document.querySelectorAll(".favorite-btn").forEach(button => {
                    const card = button.closest(".music-card");

                    if (card) {
                        updateFavoriteButton(button, card.dataset.songId);
                    }
                });

            } catch(error) {
                console.error(error);
                alert(error.message);
            }
        });

        // Ghép các phần tử
        track.appendChild(cover);
        track.appendChild(info);
        track.appendChild(playButton);
        track.appendChild(removeButton);

        favoriteSongList.appendChild(track);
    });
}