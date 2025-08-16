document.addEventListener("DOMContentLoaded", () => {
  const videosContainer = document.getElementById("videos-container");
  const searchInput = document.getElementById("search-input");
  const searchButton = document.getElementById("search-btn");
  const loadMoreButton = document.getElementById("load-more");
  const loader = document.getElementById("loader");


    // Inject CSS styles into the document
    const styleElement = document.createElement("style");
    styleElement.textContent = `
 
      .playlist-badge {
        position: absolute;
        top: 10px;
        right: 10px;
        background-color: rgba(0, 0, 0, 0.8);
        color: white;
        padding: 6px 12px;
        border-radius: 4px;
        font-size: 14px;
        font-weight: bold;
        display: flex;
        align-items: center;
        gap: 5px;
      }
      .playlist-badge i {
        font-size: 16px;
      }
 
    `;
    document.head.appendChild(styleElement);

    


  const videosPerPage = 6;
  let currentPage = 1;

  const allVideos = [
    {
      title: "رحلة الابتكار والوعي الصحي نحو صفر تسوس",
      thumbnail: "https://img.youtube.com/vi/ZSEeaZjjduw/hqdefault.jpg",
      playlistId: "PLXxX00lU8eF-c6pDsgiEKaThePwLlXDKs",
      url: "https://www.youtube.com/playlist?list=PLXxX00lU8eF-c6pDsgiEKaThePwLlXDKs",
      date: "2025-05-30",
      views: 0,
      isPlaylist: true,
    },
    {
      title: "الفلورايد ضروري لصحة الأسنان",
      thumbnail: "https://img.youtube.com/vi/dDLzldIV4GA/hqdefault.jpg",
      youtubeId: "dDLzldIV4GA",
      date: "2023-01-25",
      views: 970,
    },
    {
      title: "أهمية مستوى الpH على صحة الفم والأسنان",
      thumbnail: "https://img.youtube.com/vi/6A4RJ6HRW_w/hqdefault.jpg",
      youtubeId: "6A4RJ6HRW_w",
      date: "2023-02-10",
      views: 1200,
    },
    {
      title: "احذر !! من سحب عصب السن بدون ضرورة طبية قصوى",
      thumbnail: "https://img.youtube.com/vi/dYLeDXmdPC0/hqdefault.jpg",
      youtubeId: "dYLeDXmdPC0",
      date: "2023-03-15",
      views: 750,
    },
    {
      title: "التعقيم الجيد يحمي ابتسامتك!",
      thumbnail: "https://img.youtube.com/vi/887XWUbv4do/hqdefault.jpg",
      youtubeId: "887XWUbv4do",
      date: "2023-04-05",
      views: 890,
    },
    {
      title: "هل تستحق سرعة علاج الأسنان المخاطرة بالجودة؟",
      thumbnail: "https://img.youtube.com/vi/yh0huFSYUQk/hqdefault.jpg",
      youtubeId: "yh0huFSYUQk",
      date: "2023-04-10",
      views: 950,
    },
    {
      title: "فوبيا الجراثيم نواجهها بالتعقيم",
      thumbnail: "https://img.youtube.com/vi/w84vHYrIOLg/hqdefault.jpg",
      youtubeId: "w84vHYrIOLg",
      date: "2023-04-15",
      views: 1020,
    },
    {
      title: "التعقيم الجيد يحمي ابتسامتك!",
      thumbnail: "https://img.youtube.com/vi/d7qp_qGWWkA/hqdefault.jpg",
      youtubeId: "d7qp_qGWWkA",
      date: "2023-04-20",
      views: 1100,
    },
    {
      title: "كيف تؤثر الأمراض النفسية على صحة الأسنان؟",
      thumbnail: "https://img.youtube.com/vi/qRSYH9qS_p0/hqdefault.jpg",
      youtubeId: "qRSYH9qS_p0",
      date: "2023-04-25",
      views: 870,
    },
    {
      title: "استثمر في صحتك: العلاقة بين تكلفة القهوة وصحة الأسنان!",
      thumbnail: "https://img.youtube.com/vi/iN79DGBOj_A/hqdefault.jpg",
      youtubeId: "iN79DGBOj_A",
      date: "2023-05-01",
      views: 980,
    },
    {
      title: "استراتيجيات مواجهة الخوف من الأسنان!!",
      thumbnail: "https://img.youtube.com/vi/8nGx15FotuQ/hqdefault.jpg",
      youtubeId: "8nGx15FotuQ",
      date: "2023-05-10",
      views: 1050,
    },
    {
      title: "كيف تعبر عن امتنانك لطبيب الأسنان بعد العلاج؟",
      thumbnail: "https://img.youtube.com/vi/xLx5HwHKvIU/hqdefault.jpg",
      youtubeId: "xLx5HwHKvIU",
      date: "2023-05-15",
      views: 980,
    },
    {
      title: "علم الأسنان في الطب الشرعي مفتاح تحديد الهوية!",
      thumbnail: "https://img.youtube.com/vi/12r3irIRTKE/hqdefault.jpg",
      youtubeId: "12r3irIRTKE",
      date: "2023-05-20",
      views: 890,
    },
    {
      title: "ليش بنسأل عن مهنة المريض في طب الأسنان؟",
      thumbnail: "https://img.youtube.com/vi/yJs2h2zARQg/hqdefault.jpg",
      youtubeId: "yJs2h2zARQg",
      date: "2023-05-25",
      views: 910,
    },
    {
      title: "اهمية العناية بصحة الفم والاسنان في شهر رمضان!!",
      thumbnail: "https://img.youtube.com/vi/mK4iw3Zz0tE/hqdefault.jpg",
      youtubeId: "mK4iw3Zz0tE",
      date: "2023-05-28",
      views: 970,
    },
    {
      title: "حلم بسيط واقع معقد ! وطريقة توصل لأول مليون دولار!!",
      thumbnail: "https://img.youtube.com/vi/whFDccMuThw/hqdefault.jpg",
      youtubeId: "whFDccMuThw",
      date: "2023-06-01",
      views: 1200,
    },
    {
      title: "كيف تعبر عن استيائك من علاج طبيب الأسنان بطريقة لبقة وفعالة؟",
      thumbnail: "https://img.youtube.com/vi/D94yul980PI/hqdefault.jpg",
      youtubeId: "D94yul980PI",
      date: "2023-06-05",
      views: 930,
    },
    {
      title: "تقنيات طب الأسنان الرقمية دليلك نحو الرعاية الصحية الحديثة!",
      thumbnail: "https://img.youtube.com/vi/t630aJZcY4g/hqdefault.jpg",
      youtubeId: "t630aJZcY4g",
      date: "2023-06-10",
      views: 1000,
    },
    {
      title: "تآكل مينا الأسنان المشاكل والحلول للحفاظ على ابتسامتك!!",
      thumbnail: "https://img.youtube.com/vi/Q7N_c728ViA/hqdefault.jpg",
      youtubeId: "Q7N_c728ViA",
      date: "2023-06-15",
      views: 940,
    },
    {
      title: "الهندسة الوراثية أداة فعالة في مكافحة تسوس الأسنان!",
      thumbnail: "https://img.youtube.com/vi/XDlkTyTTHvw/hqdefault.jpg",
      youtubeId: "XDlkTyTTHvw",
      date: "2023-06-18",
      views: 880,
    },
    {
      title: "سر صرير الأسنان... وحلول لن تخطر ببالك!",
      thumbnail: "https://img.youtube.com/vi/7b0R7xxiaFg/hqdefault.jpg",
      youtubeId: "7b0R7xxiaFg",
      date: "2023-06-20",
      views: 1020,
    },
    {
      title: "ضحايا السياحة العلاجية في طب الاسنان!!",
      thumbnail: "https://img.youtube.com/vi/TotDWPOH52g/hqdefault.jpg",
      youtubeId: "TotDWPOH52g",
      date: "2023-06-22",
      views: 970,
    },
    {
      title: "للوصول إلى نسبة تسوس شبه صفرية في سوريا!!",
      thumbnail: "https://img.youtube.com/vi/QyIFr9PW9Bs/hqdefault.jpg",
      youtubeId: "QyIFr9PW9Bs",
      date: "2023-06-25",
      views: 1100,
    },
    {
      title: "نحو صفر تسوس رحلة الابتكار والوعي الصحي!!",
      thumbnail: "https://img.youtube.com/vi/ZSEeaZjjduw/hqdefault.jpg",
      youtubeId: "ZSEeaZjjduw",
      date: "2023-07-01",
      views: 1150,
    },
    {
      title: "الوصول إلى نسبة صفر تسوس في سوريا هو هدف طموح جدًا!!",
      thumbnail: "https://img.youtube.com/vi/fHrFoWOHx5w/hqdefault.jpg",
      youtubeId: "fHrFoWOHx5w",
      date: "2023-07-05",
      views: 950,
    },
    {
      title: "رحلة التغيير نحو صحة فموية أفضل!",
      thumbnail: "https://img.youtube.com/vi/7bqROPyNeS0/hqdefault.jpg",
      youtubeId: "7bqROPyNeS0",
      date: "2023-07-10",
      views: 970,
    },
  ];

  let filteredVideos = [...allVideos];

  const formatDate = (dateString) => {
    const options = { year: "numeric", month: "long", day: "numeric" };
    return new Date(dateString).toLocaleDateString("ar-EG", options);
  };

  const createVideoCard = (video) => {
    const card = document.createElement("div");
    card.className = "video-card video-appear";

    card.innerHTML = `
      <div class="video-thumbnail">
        <img src="${video.thumbnail}" alt="${video.title}">
        <div class="video-play"><i class="fas fa-play"></i></div>
        ${video.isPlaylist ? '<div class="playlist-badge"><i class="fas fa-list"></i> قائمة تشغيل</div>' : ''}
      </div>
      <div class="video-info">
        <h3>${video.title}</h3>
        <div class="video-meta">
          <i class="fas fa-calendar-alt"></i>
          <span>${formatDate(video.date)}</span>
          <i class="fas fa-eye"></i>
          <span>${video.views} مشاهدة</span>
        </div>
      </div>
    `;

    card.addEventListener("click", () => openVideoModal(video));
    return card;
  };

  const loadVideos = (page = 1, isNewSearch = false) => {
    loader.style.display = "flex";

    if (isNewSearch || page === 1) {
      videosContainer.innerHTML = "";
      currentPage = 1;
    }

    const startIndex = (page - 1) * videosPerPage;
    const endIndex = startIndex + videosPerPage;
    const videosToDisplay = filteredVideos.slice(startIndex, endIndex);

    setTimeout(() => {
      loader.style.display = "none";

      if (videosToDisplay.length === 0 && page === 1) {
        videosContainer.innerHTML = `
          <div class="no-results">
            <p>لم يتم العثور على نتائج</p>
            <button class="btn primary-btn" id="reset-search">إعادة البحث</button>
          </div>
        `;
        document
          .getElementById("reset-search")
          .addEventListener("click", resetSearch);
        return;
      }

      videosToDisplay.forEach((video, index) => {
        const card = createVideoCard(video);
        card.style.animationDelay = `${index * 0.1}s`;
        videosContainer.appendChild(card);
      });

      loadMoreButton.style.display =
        endIndex >= filteredVideos.length ? "none" : "inline-block";
    }, 800);
  };

  const searchVideos = () => {
    const searchTerm = searchInput.value.trim().toLowerCase();
    filteredVideos = searchTerm
      ? allVideos.filter((video) =>
          video.title.toLowerCase().includes(searchTerm)
        )
      : [...allVideos];
    loadVideos(1, true);
  };

  const resetSearch = () => {
    searchInput.value = "";
    filteredVideos = [...allVideos];
    loadVideos(1, true);
  };

  const openVideoModal = (video) => {
    let modal = document.querySelector(".modal");
    if (!modal) {
      modal = document.createElement("div");
      modal.className = "modal";
      document.body.appendChild(modal);
    }

    const embedUrl = video.isPlaylist
      ? `https://www.youtube.com/embed/videoseries?list=${video.playlistId}`
      : `https://www.youtube.com/embed/${video.youtubeId || ''}`;

    if (!video.isPlaylist && !video.youtubeId) {
      console.error("No valid youtubeId or playlistId for video:", video.title);
      return;
    }

    modal.innerHTML = `
      <div class="modal-content">
        <div class="modal-close"><i class="fas fa-times"></i></div>
        <div class="video-frame">
          <iframe src="${embedUrl}" 
            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
            allowfullscreen></iframe>
        </div>
      </div>
    `;

    modal.classList.add("active");
    document.body.style.overflow = "hidden";

    modal
      .querySelector(".modal-close")
      .addEventListener("click", () => closeVideoModal(modal));
    modal.addEventListener("click", (e) => {
      if (e.target === modal) closeVideoModal(modal);
    });

    document.addEventListener("keydown", (e) => {
      if (e.key === "Escape" && modal.classList.contains("active")) {
        closeVideoModal(modal);
      }
    });
  };

  const closeVideoModal = (modal) => {
    modal.classList.remove("active");
    document.body.style.overflow = "";
    const iframe = modal.querySelector("iframe");
    if (iframe) iframe.src = "";
  };

  // Event Listeners
  searchButton?.addEventListener("click", searchVideos);
  searchInput?.addEventListener("keypress", (e) => {
    if (e.key === "Enter") searchVideos();
  });
  loadMoreButton?.addEventListener("click", () => {
    currentPage++;
    loadVideos(currentPage);
  });

  // Initial Load
  loadVideos(1);

  
});