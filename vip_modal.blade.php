<!-- VIP Modal Styles -->
<style>
/* Lightbox Styles */
.lightbox-modal {
    display: none;
    position: fixed;
    z-index: 10000;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    overflow: hidden;
    background-color: rgba(0, 0, 0, 0.95);
    backdrop-filter: blur(5px);
    align-items: center;
    justify-content: center;
}

.lightbox-content {
    position: relative;
    max-width: 90%;
    max-height: 90%;
    margin: auto;
    border-radius: 4px;
    box-shadow: 0 0 50px rgba(0,0,0,0.5);
}

.lightbox-img {
    width: auto;
    height: auto;
    max-width: 100%;
    max-height: 90vh;
    display: block;
    object-fit: contain;
    animation: zoomIn 0.3s ease;
}

.lightbox-close {
    position: absolute;
    top: 20px;
    right: 30px;
    color: #f1f1f1;
    font-size: 40px;
    font-weight: bold;
    transition: 0.3s;
    cursor: pointer;
    z-index: 10001;
}

.lightbox-close:hover,
.lightbox-close:focus {
    color: #38bdf8;
    text-decoration: none;
    cursor: pointer;
}

.lightbox-prev, .lightbox-next {
    cursor: pointer;
    position: absolute;
    top: 50%;
    width: auto;
    padding: 16px;
    margin-top: -50px;
    color: white;
    font-weight: bold;
    font-size: 30px;
    transition: 0.3s linear;
    border-radius: 0 3px 3px 0;
    user-select: none;
    background-color: rgba(0,0,0,0.3);
    text-decoration: none;
     z-index: 10001;
}

.lightbox-next {
    right: 10px;
    border-radius: 3px 0 0 3px;
}

.lightbox-prev {
    left: 10px;
    border-radius: 3px 0 0 3px;
}

.lightbox-prev:hover, .lightbox-next:hover {
    background-color: rgba(56, 189, 248, 0.8);
    transform: scale(1.1);
}

@keyframes zoomIn {
    from {transform:scale(0.9);opacity:0}
    to {transform:scale(1);opacity:1}
}

/* Modal Specific Styles */
.professional-modal .ad-gallery-thumb:hover {
    transform: translateY(-2px);
    border-color: #38bdf8;
}

.professional-modal {
    animation: modalSlideUp 0.4s cubic-bezier(0.16, 1, 0.3, 1);
}

@keyframes modalSlideUp {
    from { transform: translateY(50px); opacity: 0; }
    to { transform: translateY(0); opacity: 1; }
}
</style>

<!-- Professional Car Detail Modal -->
<div id="vip-car-detail-modal-global" class="modal" style="display:none;position:fixed;top:0;left:0;width:100vw;height:100vh;background:rgba(15,23,42,0.85);backdrop-filter:blur(5px);z-index:9999;align-items:center;justify-content:center;overflow:auto;">
    <div class="ad-detail-container professional-modal" style="margin: 3rem auto; max-width: 1100px; width: 95%;">
        <button onclick="closeCarDetailModal()" class="modal-close-btn" style="position: absolute; right: 20px; top: 20px; z-index: 100;">&times;</button>
        
        <div class="ad-detail-main" style="background: rgba(255,255,255,0.98); border-radius: 1.5rem; padding: 2rem;">
            <div class="ad-gallery">
                <div class="ad-gallery-main" style="position: relative; border-radius: 12px; overflow: hidden; margin-bottom: 1rem; cursor: zoom-in;" onclick="openLightbox()">
                    <img id="mainImage" src="" alt="Car" class="ad-gallery-img" style="width: 100%; height: 400px; object-fit: cover;">
                    <div style="position: absolute; bottom: 10px; right: 10px; background: rgba(0,0,0,0.6); color: #fff; padding: 4px 12px; border-radius: 20px; font-size: 0.8rem; pointer-events: none;">Click to Enlarge</div>
                </div>
                <div class="ad-gallery-thumbs" id="galleryThumbs" style="display: flex; gap: 0.8rem; overflow-x: auto; padding-bottom: 0.5rem;"></div>
            </div>

            <div class="ad-detail-info">
                <h1 class="ad-title" id="modal-car-title" style="font-size: 2rem; font-weight: 700; color: #1e293b; margin-bottom: 0.5rem;"></h1>
                
                <div class="ad-meta" style="color: #64748b; font-size: 1.1rem; margin-bottom: 1rem; display: flex; gap: 10px; align-items: center;">
                    <span style="background: #f1f5f9; padding: 4px 12px; border-radius: 20px; font-weight: 500; font-size: 0.9rem;" id="modal-car-year"></span> 
                    <span style="background: #f1f5f9; padding: 4px 12px; border-radius: 20px; font-weight: 500; font-size: 0.9rem;" id="modal-car-mileage"></span> 
                    <span style="background: #f1f5f9; padding: 4px 12px; border-radius: 20px; font-weight: 500; font-size: 0.9rem;" id="modal-car-city"></span>
                </div>

                <div class="ad-price" id="modal-car-price" style="font-size: 2.5rem; font-weight: 800; color: #0ea5e9; letter-spacing: -1px; margin-bottom: 2rem;"></div>

                <!-- Feature Grid -->
                <div class="ad-feature-grid" style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 1rem; margin-bottom: 2.5rem;">
                     <div class="ad-feature-item" style="background: #fff; padding: 1.2rem; border-radius: 16px; text-align: center; border: 1px solid #e2e8f0; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05); transition: transform 0.2s;">
                        <span id="modal-grid-year" style="display:block; font-weight:700; color:#0f172a; font-size: 1.1rem; margin-bottom: 4px;"></span>
                        <small style="color:#64748b; font-size:0.8rem; text-transform: uppercase; letter-spacing: 0.5px;">Year</small>
                     </div>
                     <div class="ad-feature-item" style="background: #fff; padding: 1.2rem; border-radius: 16px; text-align: center; border: 1px solid #e2e8f0; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05); transition: transform 0.2s;">
                        <span id="modal-grid-fuel" style="display:block; font-weight:700; color:#0f172a; font-size: 1.1rem; margin-bottom: 4px;"></span>
                        <small style="color:#64748b; font-size:0.8rem; text-transform: uppercase; letter-spacing: 0.5px;">Fuel</small>
                     </div>
                     <div class="ad-feature-item" style="background: #fff; padding: 1.2rem; border-radius: 16px; text-align: center; border: 1px solid #e2e8f0; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05); transition: transform 0.2s;">
                        <span id="modal-grid-transmission" style="display:block; font-weight:700; color:#0f172a; font-size: 1.1rem; margin-bottom: 4px;"></span>
                        <small style="color:#64748b; font-size:0.8rem; text-transform: uppercase; letter-spacing: 0.5px;">Gear</small>
                     </div>
                     <div class="ad-feature-item" style="background: #fff; padding: 1.2rem; border-radius: 16px; text-align: center; border: 1px solid #e2e8f0; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05); transition: transform 0.2s;">
                        <span id="modal-grid-engine" style="display:block; font-weight:700; color:#0f172a; font-size: 1.1rem; margin-bottom: 4px;"></span>
                        <small style="color:#64748b; font-size:0.8rem; text-transform: uppercase; letter-spacing: 0.5px;">Engine</small>
                     </div>
                </div>

                <div class="ad-description" style="margin-bottom: 2.5rem;">
                    <h3 style="font-size: 1.3rem; font-weight: 700; color: #1e293b; margin-bottom: 1rem; padding-bottom: 0.5rem; border-bottom: 2px solid #f1f5f9; display: inline-block;">Description</h3>
                    <p id="modal-car-description" style="color: #475569; line-height: 1.8; font-size: 1.05rem; white-space: pre-line;"></p>
                </div>

                <div class="ad-specs-grid" style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 1.2rem; background: #f8fafc; padding: 2rem; border-radius: 1.5rem; border: 1px solid #e2e8f0;">
                     <div style="display: flex; justify-content: space-between; border-bottom: 1px dashed #cbd5e1; padding-bottom: 0.5rem;">
                        <span style="color: #64748b; font-weight: 500;">Color</span>
                        <span id="modal-spec-color" style="color: #0f172a; font-weight: 600;"></span>
                     </div>
                     <div style="display: flex; justify-content: space-between; border-bottom: 1px dashed #cbd5e1; padding-bottom: 0.5rem;">
                        <span style="color: #64748b; font-weight: 500;">Assembly</span>
                        <span id="modal-spec-assembly" style="color: #0f172a; font-weight: 600;"></span>
                     </div>
                     <div style="display: flex; justify-content: space-between; border-bottom: 1px dashed #cbd5e1; padding-bottom: 0.5rem;">
                        <span style="color: #64748b; font-weight: 500;">Body Type</span>
                        <span id="modal-spec-body" style="color: #0f172a; font-weight: 600;"></span>
                     </div>
                     <div style="display: flex; justify-content: space-between; border-bottom: 1px dashed #cbd5e1; padding-bottom: 0.5rem;">
                        <span style="color: #64748b; font-weight: 500;">Registered</span>
                        <span id="modal-spec-registered" style="color: #0f172a; font-weight: 600;"></span>
                     </div>
                     <div style="grid-column: 1/-1; display: flex; justify-content: space-between; margin-top: 0.5rem;">
                        <span style="color: #94a3b8; font-size: 0.9rem;">Reference ID</span>
                        <span style="color: #64748b; font-weight: 500; font-family: monospace;">#<span id="modal-spec-id"></span></span>
                     </div>
                </div>
            </div>
        </div>

        <div class="ad-detail-side" style="min-width: 300px;">
            <div class="ad-contact-card" style="background: #ffffff; color: #1e293b; padding: 1.5rem; border-radius: 1rem; box-shadow: 0 4px 15px rgba(0,0,0,0.05); border: 1px solid #e2e8f0;">
                <h3 style="color: #0f172a; margin-bottom: 0.5rem; font-size: 1.1rem; font-weight: 700;">Contact Seller</h3>
                <div style="font-size: 1rem; font-weight: 600; margin-bottom: 1.5rem; color: #64748b;" id="modal-car-seller"></div>
                
                <div style="display: flex; flex-direction: column; gap: 0.8rem;">
                    <a href="javascript:void(0)" id="modal-car-phone" style="display: flex; align-items: center; justify-content: center; gap: 10px; background: #0f172a; color: white; padding: 0.8rem 1rem; border-radius: 12px; text-decoration: none; font-weight: 500; font-size: 0.95rem; transition: all 0.2s;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path></svg> 
                        <span id="btn-text-phone">Call Now</span>
                    </a>
                    
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 0.8rem;">
                        <a href="javascript:void(0)" id="modal-car-whatsapp" target="_blank" style="display: flex; align-items: center; justify-content: center; gap: 8px; background: #22c55e; color: white; padding: 0.8rem; border-radius: 12px; text-decoration: none; font-weight: 500; font-size: 0.95rem; transition: all 0.2s;">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"></path></svg>
                            WhatsApp
                        </a>
                        <a href="javascript:void(0)" id="modal-car-email" style="display: flex; align-items: center; justify-content: center; gap: 8px; background: #ef4444; color: white; padding: 0.8rem; border-radius: 12px; text-decoration: none; font-weight: 500; font-size: 0.95rem; transition: all 0.2s;">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path><polyline points="22,6 12,13 2,6"></polyline></svg>
                            Mail
                        </a>
                    </div>
                </div>
                
                <p style="color: #94a3b8; font-size: 0.75rem; margin-top: 1.5rem; text-align: center; border-top: 1px solid #f1f5f9; padding-top: 1rem;">
                    Safety Tip: Verify vehicle and documents before payment.
                </p>
            </div>
        </div>
    </div>
</div>
<!-- Lightbox Modal -->
<div id="lightbox" class="lightbox-modal" style="display:none; position:fixed; z-index:10000; left:0; top:0; width:100%; height:100%; background:rgba(0,0,0,0.95); backdrop-filter:blur(5px); align-items:center; justify-content:center;">
    <span onclick="closeLightbox()" class="lightbox-close" style="position:absolute; top:20px; right:30px; color:#fff; font-size:40px; cursor:pointer;">&times;</span>
    <div class="lightbox-content" style="position:relative; max-width:90%; max-height:90%;">
        <a onclick="changeSlide(-1)" class="lightbox-prev" style="position:absolute; left:-60px; top:50%; color:white; font-size:40px; cursor:pointer; user-select:none;">&#10094;</a>
        <img id="lightbox-img" class="lightbox-img" src="" style="max-width:100%; max-height:90vh; object-fit:contain;">
        <a onclick="changeSlide(1)" class="lightbox-next" style="position:absolute; right:-60px; top:50%; color:white; font-size:40px; cursor:pointer; user-select:none;">&#10095;</a>
    </div>
</div>

<script>
let currentImages = [];
let currentIndex = 0;

// Helper - Defined FIRST to ensure availability
window.handleCarClick = function(element) {
    try {
        const rawData = element.getAttribute('data-ad');
        if (!rawData) {
            console.error("No data-ad attribute found");
            return;
        }
        const data = JSON.parse(rawData);
        window.openCarDetailModal(data);
    } catch (e) {
        console.error("Error handling car click:", e);
        // alert("Dbug: " + e.message);
    }
};

    // Expose to window to ensure global access
    window.openCarDetailModal = function(data) {
        console.log("Opening VIP Modal with data:", data);
        
        // Populate Strings
        document.getElementById('modal-car-title').textContent = data.title || 'No Title';
    document.getElementById('modal-car-year').textContent = data.year || 'N/A';
    document.getElementById('modal-car-mileage').textContent = data.mileage || '0 km';
    document.getElementById('modal-car-city').textContent = data.city || 'N/A';
    document.getElementById('modal-car-price').textContent = data.price || 'Contact for Price';
    document.getElementById('modal-car-description').innerHTML = data.description || 'No description available.';
    document.getElementById('modal-car-seller').textContent = data.seller || 'Owner';
    
    // Populate Specs
    document.getElementById('modal-grid-year').textContent = data.year || '-';
    document.getElementById('modal-grid-fuel').textContent = data.fuel || '-';
    document.getElementById('modal-grid-transmission').textContent = data.transmission || '-';
    document.getElementById('modal-grid-engine').textContent = data.engine || '-';
    
    document.getElementById('modal-spec-color').textContent = data.color || 'N/A';
    document.getElementById('modal-spec-assembly').textContent = data.assembly || 'N/A';
    document.getElementById('modal-spec-body').textContent = data.body || 'N/A';
    document.getElementById('modal-spec-registered').textContent = data.registered || 'N/A';
    document.getElementById('modal-spec-id').textContent = data.id || '-';

    // Contact Links
    // Phone
    let cleanPhone = (data.phone || '').replace(/[^\d+]/g, '');
    let displayPhone = data.phone || 'N/A';
    let phoneLink = 'tel:' + cleanPhone;
    
    let phoneBtn = document.getElementById('modal-car-phone');
    phoneBtn.href = phoneLink;
    document.getElementById('btn-text-phone').textContent = displayPhone;

    // WhatsApp
    let whatsappNum = (data.phone || '').replace(/[^\d]/g, ''); 
    if(whatsappNum.startsWith('03')) {
        whatsappNum = '92' + whatsappNum.substring(1);
    }
    document.getElementById('modal-car-whatsapp').href = 'https://wa.me/' + whatsappNum;

    // Email
    let emailBtn = document.getElementById('modal-car-email');
    if (data.email) {
        emailBtn.href = 'mailto:' + data.email;
        emailBtn.style.display = 'flex';
    } else {
        emailBtn.href = 'mailto:contact@garighar.com'; 
        emailBtn.style.display = 'flex';
    }

    // Gallery Logic
    currentImages = data.images;
    currentIndex = 0;
    let mainImage = document.getElementById('mainImage');
    let galleryThumbs = document.getElementById('galleryThumbs');
    
    if (Array.isArray(currentImages) && currentImages.length > 0) {
        mainImage.src = currentImages[0];
        galleryThumbs.innerHTML = currentImages.map((img, idx) => `
            <img src="${img}" class="ad-gallery-thumb" style="width:60px; height:60px; object-fit:cover; border-radius:8px; cursor:pointer; border:2px solid transparent; transition: all 0.2s;" 
            onclick="setModalMainImage(this, ${idx}, '${img}')" onmouseover="this.style.borderColor='#38bdf8'" onmouseout="this.style.borderColor='transparent'">
        `).join('');
    } else {
        // Fallback image if asset fails or empty
        mainImage.src = 'https://via.placeholder.com/800x400?text=No+Image';
        galleryThumbs.innerHTML = '';
    }

    document.getElementById('vip-car-detail-modal-global').style.display = 'flex';
    document.body.style.overflow = 'hidden';
}

function closeCarDetailModal() {
    document.getElementById('vip-car-detail-modal-global').style.display = 'none';
    document.body.style.overflow = 'auto';
}

// Gallery & Lightbox Logic
window.setModalMainImage = function(el, idx, src) {
    document.getElementById('mainImage').src = src;
    currentIndex = idx;
}

window.openLightbox = function() {
    if (!currentImages || currentImages.length === 0) return;
    document.getElementById('lightbox').style.display = 'flex';
    document.getElementById('lightbox-img').src = currentImages[currentIndex];
}

window.closeLightbox = function() {
    document.getElementById('lightbox').style.display = 'none';
}

window.changeSlide = function(n) {
    currentIndex += n;
    if (currentIndex >= currentImages.length) currentIndex = 0;
    if (currentIndex < 0) currentIndex = currentImages.length - 1;
    document.getElementById('lightbox-img').src = currentImages[currentIndex];
    
    // Also update main image
    let mainImg = document.getElementById('mainImage');
    if(mainImg) mainImg.src = currentImages[currentIndex];
}
// Update window.onclick to target new ID
window.onclick = function(event) {
    let modal = document.getElementById('vip-car-detail-modal-global');
    if (event.target == modal) {
        closeCarDetailModal();
    }
    let lightbox = document.getElementById('lightbox');
    if (event.target == lightbox) {
        closeLightbox();
    }
}
// Update keydown to target new ID
document.addEventListener('keydown', function(e) {
    if(document.getElementById('lightbox').style.display == 'flex') {
        if(e.key === "ArrowLeft") changeSlide(-1);
        if(e.key === "ArrowRight") changeSlide(1);
        if(e.key === "Escape") closeLightbox();
    } else if (document.getElementById('vip-car-detail-modal-global').style.display == 'flex') {
        if(e.key === "Escape") closeCarDetailModal();
    }
});
</script>
