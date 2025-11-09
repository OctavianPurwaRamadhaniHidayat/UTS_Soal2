const CART_KEY = "uts_promnet_cart";

function readCart(){const r=localStorage.getItem(CART_KEY);return r?JSON.parse(r):{}}

function saveCart(r){localStorage.setItem(CART_KEY,JSON.stringify(r)),updateCartCount(),renderCart()}

function updateCartCount(){const r=readCart();let t=0;for(let a in r)t+=r[a].qty;document.getElementById("cartCount").textContent=t}

function rupiah(r){return"Rp "+r.toString().replace(/\B(?=(\d{3})+(?!\d))/g,".")}

function renderCart(){const r=readCart(),t=document.getElementById("cartItems");t.innerHTML="";let a=0;const e=Object.keys(r);if(0===e.length)t.innerHTML="<p class='text-muted'>Keranjang kosong.</p>";else{e.forEach(e=>{const n=r[e],o=document.createElement("div");o.className="d-flex align-items-center mb-3",o.innerHTML=`<img src="${n.img}" style="width:60px;height:60px;object-fit:cover;border-radius:8px;margin-right:10px;"><div class="flex-grow-1"><div class="fw-bold">${n.name}</div><div class="small text-muted">${rupiah(n.price)} x ${n.qty}</div></div><div class="text-end"><div class="fw-bold">${rupiah(n.price*n.qty)}</div><button class="btn btn-sm btn-outline-danger mt-2 cancel-item-btn" data-id="${e}">Batalkan</button></div>`,t.appendChild(o),a+=n.price*n.qty})}document.getElementById("cartTotal").textContent=rupiah(a)}

function addToCart(r){const t=readCart();if(t[r.id])return void Swal.fire({icon:"info",title:"Sudah ada di keranjang",text:"Produk yang kamu pilih sudah ada dalam keranjang!",timer:2e3,showConfirmButton:!1});t[r.id]={id:r.id,name:r.name,price:parseInt(r.price),qty:1,img:r.img},saveCart(t),Swal.fire({icon:"success",title:"Berhasil",text:"Produk berhasil ditambahkan ke keranjang",timer:1400,showConfirmButton:!1})}

function removeFromCart(r){Swal.fire({title:"Apakah kamu yakin akan menghapus produk ini?",icon:"warning",showCancelButton:!0,confirmButtonText:"Hapus",cancelButtonText:"Batal"}).then(t=>{if(t.isConfirmed){const t=readCart();t[r]&&(delete t[r],saveCart(t),Swal.fire({icon:"success",title:"Terhapus",text:"Produk berhasil dihapus dari keranjang",timer:1400,showConfirmButton:!1}))}})}

document.getElementById("clearCartBtn").addEventListener("click",function(){Swal.fire({title:"Kosongkan keranjang?",text:"Semua item akan dihapus dari keranjang.",icon:"warning",showCancelButton:!0,confirmButtonText:"Ya, kosongkan",cancelButtonText:"Batal"}).then(r=>{r.isConfirmed&&(localStorage.removeItem(CART_KEY),updateCartCount(),renderCart(),Swal.fire({icon:"success",title:"Keranjang kosong",timer:1200,showConfirmButton:!1}))})}),document.getElementById("checkoutBtn").addEventListener("click",function(){const r=readCart(),t=Object.keys(r);if(0===t.length)return void Swal.fire({icon:"info",title:"Keranjang kosong",text:"Tambahkan produk terlebih dahulu",timer:1400,showConfirmButton:!1});Swal.fire({icon:"success",title:"Checkout",text:"Proses checkout (simulasi) berhasil. Terima kasih!",timer:1600,showConfirmButton:!1}).then(()=>{localStorage.removeItem(CART_KEY),updateCartCount(),renderCart();const r=document.getElementById("cartCanvas"),t=bootstrap.Offcanvas.getInstance(r);t&&t.hide()})}),document.addEventListener("click",function(r){if(r.target&&r.target.classList.contains("add-to-cart-btn")){const t=r.target,a={id:t.dataset.id,name:t.dataset.name,price:t.dataset.price,img:t.dataset.img};addToCart(a)}else r.target&&r.target.classList.contains("cancel-item-btn")&&removeFromCart(r.target.dataset.id)}),updateCartCount(),renderCart();

