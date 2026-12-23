const fs = require('fs');
const path = require('path');

const projectDir = process.env.PROJECT_DIR;
const frontendDir = path.join(projectDir, 'frontend');
const productDetailPath = path.join(frontendDir, 'src', 'pages', 'ProductDetailPage.jsx');

const code = `import React, { useState, useEffect } from 'react';
import { useParams, Link, useNavigate } from 'react-router-dom';
import { productApi, storeInfoApi } from '../services/api';
import { useCart } from '../context/CartContext';
import ProductCard from '../components/ProductCard';
import {
  ShoppingBag,
  Zap,
  ShieldCheck,
  Truck,
  Award,
  Search,
  ChevronLeft,
  ChevronRight,
  X,
  Play,

  Phone,
  MessageCircle,
  Eye,
  CheckCircle,
  Clock,
  Sparkles
} from 'lucide-react';

const ProductDetailPage = () => {
  const { id } = useParams();
  const navigate = useNavigate();
  const { addToCart } = useCart();

  const [product, setProduct] = useState(null);
  const [related, setRelated] = useState([]);
  const [storeInfo, setStoreInfo] = useState({
    hotline: '0708.362.513',
    address: '553/16/4 Đ. Lũy Bán Bích, P. Phú Thạnh, TP.HCM'
  });
  const [quantity, setQuantity] = useState(1);
  const [loading, setLoading] = useState(true);

  // Gallery & Lightbox states
  const [activePhotoIndex, setActivePhotoIndex] = useState(0);
  const [lightboxOpen, setLightboxOpen] = useState(false);
  const [videoModalOpen, setVideoModalOpen] = useState(false);
  const [activeTab, setActiveTab] = useState('mota'); // 'mota', 'thongso', 'phongthuy', 'baohanh'

  useEffect(() => {
    const fetchDetail = async () => {
      try {
        const [prodRes, storeRes] = await Promise.all([
          productApi.getById(id),
          storeInfoApi.getMain().catch(() => null)
        ]);

        if (prodRes.success) {
          setProduct(prodRes.data);
          setRelated(prodRes.related || []);
        }
        if (storeRes && storeRes.data) {
          setStoreInfo(storeRes.data);
        }
      } catch (err) {
        console.error('Lỗi tải sản phẩm:', err);
      } finally {
        setLoading(false);
      }
    };
    fetchDetail();
  }, [id]);

  // Keyboard navigation for Lightbox
  useEffect(() => {
    const handleKeyDown = (e) => {
      if (!lightboxOpen) return;
      if (e.key === 'Escape') setLightboxOpen(false);
      if (e.key === 'ArrowLeft') navigateLightbox(-1);
      if (e.key === 'ArrowRight') navigateLightbox(1);
    };
    window.addEventListener('keydown', handleKeyDown);
    return () => window.removeEventListener('keydown', handleKeyDown);
  }, [lightboxOpen, activePhotoIndex]);

  if (loading) {
    return (
      <div className="container" style={{ padding: '80px 0', textAlign: 'center', color: 'var(--text-muted)' }}>
        Đang tải thông tin hiện vật đồ gỗ...
      </div>
    );
  }

  if (!product) {
    return (
      <div className="container" style={{ padding: '80px 0', textAlign: 'center' }}>
        <h2>Không tìm thấy sản phẩm</h2>
        <Link to="/sanpham" className="btn-gold" style={{ marginTop: '16px' }}>
          Xem danh mục sản phẩm
        </Link>
      </div>
    );
  }

  // Danh sách ảnh chi tiết cho Gallery
  const defaultGallery = [
    { src: \`/imagetourdien/\${product.image}\`, title: \`\${product.name} (Toàn cảnh tác phẩm)\` },
    { src: '/imagetourdien/truong_ky_co_do_xuong.jpg', title: 'Toàn cảnh bộ trường kỷ tại xưởng mộc' },
    { src: '/imagetourdien/truong_ky_co_do_doan.jpg', title: 'Đoản ghế dài 2m đục tích cổ đồ' },
    { src: '/imagetourdien/truong_ky_co_do_tua.jpg', title: 'Lô tựa tam cấp và đường nét đục tích' },
    { src: '/imagetourdien/truong_ky_co_do_ban.jpg', title: 'Bàn đại tích hợp sàn đựng khay trà' },
    { src: '/imagetourdien/truong_ky_co_do_chan.jpg', title: 'Chân ghế vuông 12cm & dơi ngậm chữ thọ' },
    { src: '/imagetourdien/thumb_7.jpg', title: 'Kỹ thuật móc mỏ và hàng con tiện' },
    { src: '/imagetourdien/thumb_8.jpg', title: 'Chất gỗ gụ khô kiệt lên ten tự nhiên' }
  ];

  const galleryList = product.gallery && product.gallery.length > 0
    ? product.gallery.map((g, i) => ({ src: \`/imagetourdien/\${g}\`, title: \`Góc máy \${i + 1}\` }))
    : defaultGallery;

  const currentPhoto = galleryList[activePhotoIndex] || galleryList[0];

  const navigateLightbox = (dir) => {
    setActivePhotoIndex((prev) => {
      let next = prev + dir;
      if (next < 0) next = galleryList.length - 1;
      if (next >= galleryList.length) next = 0;
      return next;
    });
  };

  const originalPrice = product.price > 0
    ? Math.ceil((product.price * 1.06) / 100000) * 100000
    : 0;

  const handleBuyNow = () => {
    addToCart(product, quantity);
    navigate('/checkout');
  };

  return (
    <div style={{ background: 'var(--bg-cream, #faf7f2)', padding: '24px 0 80px 0' }}>
      <div className="container">
        {/* Breadcrumb */}
        <div style={{ display: 'flex', alignItems: 'center', gap: '8px', fontSize: '0.85rem', color: 'var(--text-muted)', marginBottom: '24px' }}>
          <Link to="/" style={{ color: 'var(--gold-700)' }}>Trang chủ</Link>
          <span>/</span>
          <Link to="/sanpham" style={{ color: 'var(--gold-700)' }}>Đồ Gỗ Xưa</Link>
          <span>/</span>
          <span style={{ color: 'var(--wood-900)', fontWeight: '600' }}>{product.name}</span>
        </div>

        {/* ================= 2-COLUMN SHOWCASE ================= */}
        <div style={{
          display: 'grid',
          gridTemplateColumns: 'repeat(auto-fit, minmax(340px, 1fr))',
          gap: '40px',
          alignItems: 'start',
          marginBottom: '50px'
        }}>
          {/* CỘT TRÁI: GALLERY & ẢNH ĐA GÓC MÁY */}
          <div>
            <div style={{
              background: '#ffffff',
              borderRadius: '16px',
              border: '1px solid #ebdcd0',
              padding: '16px',
              boxShadow: '0 8px 25px rgba(53, 26, 12, 0.06)'
            }}>
              {/* Main Viewport */}
              <div
                style={{
                  position: 'relative',
                  background: '#f8f5ee',
                  borderRadius: '12px',
                  overflow: 'hidden',
                  height: '420px',
                  display: 'flex',
                  alignItems: 'center',
                  justifyContent: 'center',
                  cursor: 'zoom-in',
                  border: '1px solid rgba(212, 175, 55, 0.2)'
                }}
                onClick={() => setLightboxOpen(true)}
              >
                {/* Red Discount Badge */}
                <div style={{
                  position: 'absolute',
                  top: '16px',
                  left: '16px',
                  background: 'linear-gradient(135deg, #b71c1c, #d32f2f)',
                  color: '#ffffff',
                  fontWeight: '800',
                  fontSize: '0.82rem',
                  letterSpacing: '0.5px',
                  padding: '6px 16px',
                  borderRadius: '30px',
                  boxShadow: '0 4px 12px rgba(183, 28, 28, 0.4)',
                  zIndex: 2,
                  display: 'flex',
                  alignItems: 'center',
                  gap: '5px'
                }}>
                  <Sparkles size={14} /> GIẢM GIÁ!
                </div>

                {/* Zoom Icon Button */}
                <button
                  type="button"
                  onClick={(e) => {
                    e.stopPropagation();
                    setLightboxOpen(true);
                  }}
                  title="Phóng to ảnh full-size"
                  style={{
                    position: 'absolute',
                    top: '16px',
                    right: '16px',
                    width: '42px',
                    height: '42px',
                    borderRadius: '50%',
                    background: 'rgba(255, 255, 255, 0.92)',
                    backdropFilter: 'blur(4px)',
                    border: '1px solid rgba(212, 175, 55, 0.4)',
                    color: 'var(--wood-900, #542b14)',
                    display: 'flex',
                    alignItems: 'center',
                    justifyContent: 'center',
                    cursor: 'pointer',
                    boxShadow: '0 4px 15px rgba(0, 0, 0, 0.12)',
                    zIndex: 2
                  }}
                >
                  <Search size={18} />
                </button>

                <img
                  src={currentPhoto.src}
                  alt={currentPhoto.title}
                  style={{
                    width: '100%',
                    height: '100%',
                    objectFit: 'contain',
                    transition: 'transform 0.4s ease'
                  }}
                  onError={(e) => { e.target.src = '/imagetourdien/truong_ky_kham_oc.jpg'; }}
                />
              </div>

              {/* Thumbnails Grid (8 ô ảnh chi tiết - Giống hệt Ảnh 1) */}
              <div style={{
                display: 'grid',
                gridTemplateColumns: 'repeat(4, 1fr)',
                gap: '10px',
                marginTop: '14px'
              }}>
                {galleryList.map((item, idx) => (
                  <div
                    key={idx}
                    onClick={() => setActivePhotoIndex(idx)}
                    style={{
                      aspectRatio: '1 / 1',
                      borderRadius: '8px',
                      overflow: 'hidden',
                      cursor: 'pointer',
                      border: idx === activePhotoIndex ? '2px solid #a01717' : '2px solid #e8dec8',
                      boxShadow: idx === activePhotoIndex ? '0 0 0 2px rgba(160, 23, 23, 0.2)' : 'none',
                      background: '#f8f5ee',
                      transition: 'all 0.2s'
                    }}
                  >
                    <img
                      src={item.src}
                      alt={item.title}
                      style={{ width: '100%', height: '100%', objectFit: 'cover' }}
                      onError={(e) => { e.target.src = '/imagetourdien/truong_ky_kham_oc.jpg'; }}
                    />
                  </div>
                ))}
              </div>
            </div>

            {/* Khung cam kết vận chuyển */}
            <div style={{
              background: '#ffffff',
              borderRadius: '14px',
              border: '1px solid #ebdcd0',
              padding: '18px 20px',
              marginTop: '20px'
            }}>
              <div style={{ display: 'flex', alignItems: 'center', gap: '12px', marginBottom: '12px' }}>
                <ShieldCheck size={28} color="var(--gold-600, #c9971c)" />
                <div>
                  <h4 style={{ margin: 0, fontSize: '0.95rem', color: 'var(--wood-900, #542b14)', fontWeight: 'bold' }}>
                    Cam Kết Chất Lượng Đồ Gỗ Quý
                  </h4>
                  <span style={{ fontSize: '0.8rem', color: 'var(--text-muted)' }}>
                    Kiểm định mộc cổ truyền & bảo hành trọn đời
                  </span>
                </div>
              </div>
              <ul style={{ listStyle: 'none', margin: 0, padding: 0, fontSize: '0.86rem', color: 'var(--text-main)', display: 'flex', flexDirection: 'column', gap: '8px' }}>
                <li style={{ display: 'flex', alignItems: 'center', gap: '8px' }}>
                  <Truck size={16} color="var(--gold-600)" /> Giao hàng toàn quốc bằng xe tải có bọc xốp 3 lớp chống va đập.
                </li>
                <li style={{ display: 'flex', alignItems: 'center', gap: '8px' }}>
                  <CheckCircle size={16} color="#27ae60" /> Kiểm tra đồ gỗ tại nhà ưng ý mộc mới thanh toán tiền.
                </li>
                <li style={{ display: 'flex', alignItems: 'center', gap: '8px' }}>
                  <Award size={16} color="var(--gold-600)" /> Cam kết gỗ quý chuẩn 100%, bảo hành chống mối mọt trọn đời.
                </li>
              </ul>
            </div>
          </div>

          {/* CỘT PHẢI: THÔNG SỐ, GIÁ BÁN, VIDEO & NÚT MUA */}
          <div>
            {/* Tên sản phẩm */}
            <h1 style={{
              fontSize: '2.1rem',
              color: '#7b1113',
              fontFamily: "'Playfair Display', serif",
              lineHeight: 1.25,
              marginBottom: '8px'
            }}>
              {product.name}
            </h1>

            {/* Mã sản phẩm & Trạng thái kho */}
            <div style={{
              display: 'flex',
              justifyContent: 'space-between',
              alignItems: 'center',
              paddingBottom: '10px',
              marginBottom: '16px',
              borderBottom: '1px solid rgba(229, 215, 200, 0.6)',
              fontSize: '0.92rem',
              color: '#6d5b50'
            }}>
              <div>Mã sản phẩm: <strong style={{ color: '#1b100a' }}>2865</strong></div>
              <div style={{ display: 'flex', alignItems: 'center', gap: '12px' }}>
                <span style={{ display: 'flex', alignItems: 'center', gap: '4px' }}>
                  <Eye size={15} color="var(--gold-600)" /> {product.views || 1} lượt xem
                </span>
                <span>|</span>
                <span style={{ color: product.stock > 0 ? '#27ae60' : '#c0392b', fontWeight: 'bold' }}>
                  {product.stock > 0 ? 'Còn hàng' : 'Đã bán'}
                </span>
              </div>
            </div>

            {/* Giá gạch ngang & Giá bán nổi bật */}
            <div style={{ display: 'flex', alignItems: 'baseline', gap: '16px', marginBottom: '18px' }}>
              {originalPrice > product.price && (
                <span style={{ fontSize: '1.25rem', color: '#9e9087', textDecoration: 'line-through', fontWeight: '500' }}>
                  {originalPrice.toLocaleString('vi-VN')} đ
                </span>
              )}
              <span style={{
                fontFamily: "'Playfair Display', serif",
                fontSize: '2.3rem',
                fontWeight: '800',
                color: '#a01717'
              }}>
                {product.price.toLocaleString('vi-VN')} đ
              </span>
            </div>

            {/* BẢNG ĐIỂM THÔNG SỐ (BULLET SPECIFICATIONS - Giống hệt Ảnh 1) */}
            <div style={{
              background: '#ffffff',
              border: '1px solid #ebdcd0',
              borderLeft: '4px solid var(--gold-600, #c9971c)',
              borderRadius: '12px',
              padding: '16px 20px',
              marginBottom: '22px',
              boxShadow: '0 4px 15px rgba(53, 26, 12, 0.03)'
            }}>
              <ul style={{ listStyle: 'none', margin: 0, padding: 0, display: 'flex', flexDirection: 'column', gap: '10px', fontSize: '0.95rem' }}>
                <li style={{ position: 'relative', paddingLeft: '18px', lineHeight: 1.6 }}>
                  <span style={{ position: 'absolute', left: 0, top: '-2px', color: '#a01717', fontWeight: 'bold', fontSize: '1.2rem' }}>•</span>
                  <strong>Bộ sản phẩm gồm:</strong> 03 sản phẩm (bao gồm 02 ghế dài và 01 bàn).
                </li>
                <li style={{ position: 'relative', paddingLeft: '18px', lineHeight: 1.6 }}>
                  <span style={{ position: 'absolute', left: 0, top: '-2px', color: '#a01717', fontWeight: 'bold', fontSize: '1.2rem' }}>•</span>
                  <strong>Kích thước:</strong>
                  <div style={{ marginTop: '4px', color: '#4a3b32', whiteSpace: 'pre-line' }}>
                    {product.dimensions || 'Đoản ghế: 2m – 68cm (phủ bì)\\nBàn: Rộng 75 cm x Cao 80 cm x Dài 150 cm.'}
                  </div>
                </li>
                <li style={{ position: 'relative', paddingLeft: '18px', lineHeight: 1.6 }}>
                  <span style={{ position: 'absolute', left: 0, top: '-2px', color: '#a01717', fontWeight: 'bold', fontSize: '1.2rem' }}>•</span>
                  <strong>Chất liệu:</strong> {product.material || 'Gỗ gụ mật tự nhiên'}
                </li>
                <li style={{ position: 'relative', paddingLeft: '18px', lineHeight: 1.6 }}>
                  <span style={{ position: 'absolute', left: 0, top: '-2px', color: '#a01717', fontWeight: 'bold', fontSize: '1.2rem' }}>•</span>
                  <strong>Năm sản xuất / Tình trạng:</strong> {product.condition || 'Mới / Nguyên mộc xưa'}
                </li>
                {product.origin && (
                  <li style={{ position: 'relative', paddingLeft: '18px', lineHeight: 1.6 }}>
                    <span style={{ position: 'absolute', left: 0, top: '-2px', color: '#a01717', fontWeight: 'bold', fontSize: '1.2rem' }}>•</span>
                    <strong>Xuất xứ:</strong> {product.origin}
                  </li>
                )}
              </ul>
            </div>

            {/* VIDEO SẢN PHẨM (YOUTUBE PREVIEW - Giống hệt Ảnh 1) */}
            <div style={{ marginBottom: '24px' }}>
              <div style={{ fontSize: '1.05rem', fontWeight: 'bold', color: '#1b100a', marginBottom: '10px', display: 'flex', alignItems: 'center', gap: '8px' }}>
                Video sản phẩm:
              </div>
              <div
                onClick={() => setVideoModalOpen(true)}
                style={{
                  position: 'relative',
                  borderRadius: '14px',
                  overflow: 'hidden',
                  border: '1px solid #ebdcd0',
                  boxShadow: '0 8px 25px rgba(0, 0, 0, 0.1)',
                  background: '#000000',
                  cursor: 'pointer',
                  aspectRatio: '16 / 10',
                  maxHeight: '220px'
                }}
              >
                <img
                  src="/imagetourdien/video_cover_truong_ky.jpg"
                  alt="Video Giới Thiệu Trường Kỷ"
                  style={{ width: '100%', height: '100%', objectFit: 'cover' }}
                  onError={(e) => { e.target.src = '/imagetourdien/truong_ky_co_do_xuong.jpg'; }}
                />
                <div style={{
                  position: 'absolute',
                  top: '50%',
                  left: '50%',
                  transform: 'translate(-50%, -50%)',
                  width: '64px',
                  height: '64px',
                  borderRadius: '50%',
                  background: 'rgba(220, 38, 38, 0.92)',
                  display: 'flex',
                  alignItems: 'center',
                  justifyContent: 'center',
                  color: '#ffffff',
                  boxShadow: '0 0 0 8px rgba(255, 255, 255, 0.25), 0 8px 25px rgba(0, 0, 0, 0.35)'
                }}>
                  <Play size={26} fill="#ffffff" style={{ marginLeft: '4px' }} />
                </div>
              </div>
            </div>

            {/* SỐ LƯỢNG & NÚT MUA HÀNG */}
            {product.stock > 0 ? (
              <div style={{ display: 'flex', gap: '12px', alignItems: 'center', flexWrap: 'wrap', marginBottom: '20px' }}>
                <div style={{
                  display: 'flex',
                  alignItems: 'center',
                  border: '1.5px solid #ebdcd0',
                  borderRadius: '30px',
                  background: '#ffffff',
                  overflow: 'hidden',
                  width: '120px'
                }}>
                  <button
                    type="button"
                    onClick={() => setQuantity(Math.max(1, quantity - 1))}
                    style={{ width: '36px', height: '42px', border: 'none', background: 'transparent', cursor: 'pointer', fontSize: '1.2rem', fontWeight: 'bold' }}
                  >
                    -
                  </button>
                  <span style={{ flex: 1, textAlign: 'center', fontWeight: 'bold' }}>{quantity}</span>
                  <button
                    type="button"
                    onClick={() => setQuantity(quantity + 1)}
                    style={{ width: '36px', height: '42px', border: 'none', background: 'transparent', cursor: 'pointer', fontSize: '1.2rem', fontWeight: 'bold' }}
                  >
                    +
                  </button>
                </div>

                <button
                  type="button"
                  onClick={() => addToCart(product, quantity)}
                  style={{
                    background: 'linear-gradient(135deg, #d4af37, #b8860b)',
                    color: '#1b100a',
                    fontWeight: 'bold',
                    border: 'none',
                    borderRadius: '30px',
                    padding: '12px 24px',
                    boxShadow: '0 4px 15px rgba(212, 175, 55, 0.3)',
                    cursor: 'pointer',
                    display: 'flex',
                    alignItems: 'center',
                    gap: '8px'
                  }}
                >
                  <ShoppingBag size={18} /> THÊM VÀO GIỎ HÀNG
                </button>

                <button
                  type="button"
                  onClick={handleBuyNow}
                  style={{
                    background: 'linear-gradient(135deg, #a01717, #7b1113)',
                    color: '#ffffff',
                    fontWeight: 'bold',
                    border: 'none',
                    borderRadius: '30px',
                    padding: '12px 28px',
                    boxShadow: '0 4px 15px rgba(160, 23, 23, 0.3)',
                    cursor: 'pointer',
                    display: 'flex',
                    alignItems: 'center',
                    gap: '8px'
                  }}
                >
                  <Zap size={18} /> MUA NGAY
                </button>
              </div>
            ) : (
              <div style={{ background: '#f5f5f5', borderRadius: '12px', padding: '16px', textAlign: 'center', color: '#777', marginBottom: '20px' }}>
                Tác phẩm này hiện đã có khách đặt. Quý khách vui lòng liên hệ nghệ nhân để làm mộc tương tự!
              </div>
            )}

            {/* DẢI TƯ VẤN HOTLINE & ZALO TRỰC TIẾP */}
            <div style={{
              background: 'linear-gradient(135deg, #fdfbf7, #f7f1e6)',
              border: '1px dashed var(--gold-600, #c9971c)',
              borderRadius: '14px',
              padding: '14px 18px',
              display: 'flex',
              alignItems: 'center',
              justifyContent: 'space-between',
              flexWrap: 'wrap',
              gap: '12px'
            }}>
              <div>
                <span style={{ display: 'block', fontSize: '0.8rem', color: 'var(--text-muted)' }}>
                  Tư vấn thẩm định & xem mộc trực tiếp qua video:
                </span>
                <strong style={{ color: '#a01717', fontSize: '1.25rem' }}>
                  {storeInfo.hotline || '0708.362.513'}
                </strong>
              </div>
              <div style={{ display: 'flex', gap: '8px' }}>
                <a
                  href={\`tel:\${(storeInfo.hotline || '0708362513').replace(/[^0-9]/g, '')}\`}
                  className="btn-gold"
                  style={{ padding: '8px 16px', fontSize: '0.85rem', borderRadius: '20px' }}
                >
                  <Phone size={14} /> Gọi ngay
                </a>
                <a
                  href={\`https://zalo.me/\${(storeInfo.hotline || '0708362513').replace(/[^0-9]/g, '')}\`}
                  target="_blank"
                  rel="noreferrer"
                  style={{
                    background: '#0068ff',
                    color: '#fff',
                    padding: '8px 16px',
                    fontSize: '0.85rem',
                    borderRadius: '20px',
                    display: 'flex',
                    alignItems: 'center',
                    gap: '6px',
                    textDecoration: 'none',
                    fontWeight: 'bold'
                  }}
                >
                  <MessageCircle size={14} /> Chat Zalo
                </a>
              </div>
            </div>
          </div>
        </div>

        {/* ================= HỆ THỐNG TABS MÔ TẢ CHI TIẾT (GIỐNG HỆT ẢNH 2, 3, 4) ================= */}
        <div style={{
          background: '#ffffff',
          borderRadius: '18px',
          border: '1px solid #ebdcd0',
          boxShadow: '0 10px 30px rgba(53, 26, 12, 0.05)',
          overflow: 'hidden',
          marginBottom: '60px'
        }}>
          {/* Thanh chọn Tab */}
          <div style={{
            display: 'flex',
            borderBottom: '2px solid #e5d7c8',
            background: '#f9f5ed',
            padding: '0 20px',
            overflowX: 'auto'
          }}>
            <button
              onClick={() => setActiveTab('mota')}
              style={{
                fontFamily: "'Playfair Display', serif",
                fontSize: '1.05rem',
                fontWeight: 'bold',
                color: activeTab === 'mota' ? '#a01717' : '#5d483c',
                padding: '16px 24px',
                border: 'none',
                background: activeTab === 'mota' ? '#ffffff' : 'transparent',
                borderBottom: activeTab === 'mota' ? '3px solid #a01717' : '3px solid transparent',
                cursor: 'pointer',
                letterSpacing: '0.5px'
              }}
            >
              MÔ TẢ
            </button>
            <button
              onClick={() => setActiveTab('thongso')}
              style={{
                fontFamily: "'Playfair Display', serif",
                fontSize: '1.05rem',
                fontWeight: 'bold',
                color: activeTab === 'thongso' ? '#a01717' : '#5d483c',
                padding: '16px 24px',
                border: 'none',
                background: activeTab === 'thongso' ? '#ffffff' : 'transparent',
                borderBottom: activeTab === 'thongso' ? '3px solid #a01717' : '3px solid transparent',
                cursor: 'pointer',
                letterSpacing: '0.5px'
              }}
            >
              THÔNG SỐ & MỘC CỔ
            </button>
            <button
              onClick={() => setActiveTab('phongthuy')}
              style={{
                fontFamily: "'Playfair Display', serif",
                fontSize: '1.05rem',
                fontWeight: 'bold',
                color: activeTab === 'phongthuy' ? '#a01717' : '#5d483c',
                padding: '16px 24px',
                border: 'none',
                background: activeTab === 'phongthuy' ? '#ffffff' : 'transparent',
                borderBottom: activeTab === 'phongthuy' ? '3px solid #a01717' : '3px solid transparent',
                cursor: 'pointer',
                letterSpacing: '0.5px'
              }}
            >
              Ý NGHĨA PHONG THỦY
            </button>
            <button
              onClick={() => setActiveTab('baohanh')}
              style={{
                fontFamily: "'Playfair Display', serif",
                fontSize: '1.05rem',
                fontWeight: 'bold',
                color: activeTab === 'baohanh' ? '#a01717' : '#5d483c',
                padding: '16px 24px',
                border: 'none',
                background: activeTab === 'baohanh' ? '#ffffff' : 'transparent',
                borderBottom: activeTab === 'baohanh' ? '3px solid #a01717' : '3px solid transparent',
                cursor: 'pointer',
                letterSpacing: '0.5px'
              }}
            >
              BẢO HÀNH & VẬN CHUYỂN
            </button>
          </div>

          {/* Nội dung Tab */}
          <div style={{ padding: '36px 40px' }}>
            {/* TAB 1: MÔ TẢ (GIỐNG HỆT ẢNH 2, 3, 4) */}
            {activeTab === 'mota' && (
              <div>
                <h3 style={{
                  fontFamily: "'Playfair Display', serif",
                  fontSize: '1.45rem',
                  fontWeight: 'bold',
                  color: '#1a237e',
                  marginBottom: '18px'
                }}>
                  THÔNG TIN {product.name.toUpperCase()} GỖ GỤ
                </h3>

                {/* Tóm tắt Bullet */}
                <div style={{
                  background: '#faf7f2',
                  border: '1px solid #ebdcd0',
                  borderRadius: '12px',
                  padding: '16px 20px',
                  marginBottom: '24px'
                }}>
                  <ul style={{ listStyle: 'none', margin: 0, padding: 0, display: 'flex', flexDirection: 'column', gap: '8px', fontSize: '0.95rem' }}>
                    <li>• <strong>Bộ sản phẩm gồm:</strong> 03 sản phẩm (bao gồm 02 ghế dài và 01 bàn).</li>
                    <li>• <strong>Kích thước:</strong> Đoản ghế: 2m – 68cm / Bàn: Rộng 75 cm x Cao 80 cm x Dài 150 cm .</li>
                    <li>• <strong>Chất liệu:</strong> {product.material || 'Gỗ gụ mật'}</li>
                    <li>• <strong>Năm sản xuất:</strong> {product.condition || 'Mới / Nguyên mộc xưa'}</li>
                  </ul>
                </div>

                <p style={{ fontSize: '1.02rem', lineHeight: '1.85', color: '#2c1a0f', marginBottom: '16px' }}>
                  Với kích thước đại to cao, kết hợp hoàn hảo giữa phong cách móc mỏ và con tiện, lô tựa ghế được đục tích <strong>"cổ đồ"</strong> nên bộ ghế được lấy tên là <strong>trường kỷ đại – tích cổ đồ</strong>.
                </p>
                <p style={{ fontSize: '1.02rem', lineHeight: '1.85', color: '#2c1a0f', marginBottom: '24px' }}>
                  Bàn được đóng theo hình chữ nhật to và dài (dài 1m50 – rộng 69cm) có thể thoải mái tiếp khách, uống trà, đặt mâm cỗ trên đó. Dưới gầm bàn được chúng tôi làm thêm sàn ghế rất tiện dụng dùng để chứa hộp trà, thuốc lá, khăn lau bàn,...
                </p>

                {/* HÌNH ẢNH 1: TẠI CƠ SỞ (ẢNH 2) */}
                <h4 style={{ fontSize: '1.15rem', fontWeight: 'bold', color: '#1a237e', textAlign: 'center', marginTop: '32px', marginBottom: '16px' }}>
                  Hình ảnh bộ trường kỷ đại – tích cổ đồ tại cơ sở:
                </h4>
                <div style={{ textAlign: 'center', marginBottom: '32px', cursor: 'pointer' }} onClick={() => { setActivePhotoIndex(0); setLightboxOpen(true); }}>
                  <img
                    src="/imagetourdien/truong_ky_co_do_main.jpg"
                    alt="Bộ trường kỷ đại tích cổ đồ tại cơ sở"
                    style={{ maxWidth: '100%', borderRadius: '12px', border: '1px solid #ebdcd0', boxShadow: '0 6px 20px rgba(0,0,0,0.08)' }}
                    onError={(e) => { e.target.src = \`/imagetourdien/\${product.image}\`; }}
                  />
                  <div style={{ fontSize: '0.92rem', color: '#666', marginTop: '8px' }}>
                    Hình ảnh bộ trường kỷ đại – tích cổ đồ chụp thực tế tại showroom cơ sở
                  </div>
                </div>

                {/* SECTION 2: Ý NGHĨA HÌNH TƯỢNG (ẢNH 3 & 4) */}
                <h4 style={{
                  fontFamily: "'Playfair Display', serif",
                  fontSize: '1.35rem',
                  fontWeight: 'bold',
                  color: '#8c2d19',
                  marginTop: '36px',
                  marginBottom: '16px',
                  textTransform: 'uppercase',
                  letterSpacing: '0.5px'
                }}>
                  Ý NGHĨA CỦA NHỮNG HÌNH TƯỢNG TRÊN BỘ TRƯỜNG KỶ ĐẠI – CỔ ĐỒ
                </h4>
                <p style={{ fontSize: '1.02rem', lineHeight: '1.85', color: '#2c1a0f', marginBottom: '16px' }}>
                  Hình tượng <strong>"cổ đồ"</strong> có ý nghĩa mang lại cuộc sống an lạc và sự thịnh vượng cho gia chủ. Cái tên cổ đồ còn thể hiện đây là một món đồ cổ, những món đồ mà cha ông ta thời xưa dùng để chơi. Những lúc thiên hạ thái bình là lúc người dân được sống cuộc sống bình an, không tranh chấp danh lợi, Những món đồ đó thể hiện được ý nghĩa về cuộc sống.
                </p>
                <p style={{ fontSize: '1.02rem', lineHeight: '1.85', color: '#2c1a0f', marginBottom: '24px' }}>
                  Bộ trường kỷ đại được chế tác trên chất liệu gỗ gụ bền đẹp, chắc chắn. Loại gỗ có giá trị lâu dài về kinh tế lẫn nghệ thuật.
                </p>

                {/* HÌNH ẢNH 2: TẠI XƯỞNG (ẢNH 3) */}
                <div style={{ textAlign: 'center', marginBottom: '32px', cursor: 'pointer' }} onClick={() => { setActivePhotoIndex(1); setLightboxOpen(true); }}>
                  <img
                    src="/imagetourdien/truong_ky_co_do_xuong.jpg"
                    alt="Bàn ghế trường kỷ đại tại xưởng"
                    style={{ maxWidth: '100%', borderRadius: '12px', border: '1px solid #ebdcd0', boxShadow: '0 6px 20px rgba(0,0,0,0.08)' }}
                  />
                  <div style={{ fontSize: '0.92rem', color: '#666', marginTop: '8px' }}>
                    Bàn ghế trường kỷ đại
                  </div>
                </div>

                {/* ĐÁNH GIÁ ĐỤC CHẠM & CHÂN GHẾ (ẢNH 3) */}
                <p style={{ fontSize: '1.02rem', lineHeight: '1.85', color: '#2c1a0f', marginBottom: '16px' }}>
                  <strong>Bộ trường kỷ cổ đồ đại</strong> với những chi tiết nhỏ được chúng tôi hoàn thiện kỹ, tỉ mỉ nhất, với nét đục sắc nét nhất. <strong>Chân ghế vuông 12cm</strong>, đục lấy nền sâu 3mm, gồm các họa tiết nhỏ đục dắt với nhau.
                </p>

                {/* QUOTE BLOCK (ẢNH 3) */}
                <div style={{
                  borderLeft: '3px solid #8c2d19',
                  padding: '10px 18px',
                  margin: '18px 0 24px 0',
                  background: '#fdfbf7',
                  color: '#8c2d19',
                  fontStyle: 'italic',
                  fontSize: '0.98rem'
                }}>
                  &gt; Tham khảo: <span style={{ fontWeight: 'bold' }}>bộ ghế trường kỷ cổ đồ</span>
                </div>

                {/* HÌNH ẢNH 3: ĐOẢN GHẾ CHÍNH DIỆN (ẢNH 4) */}
                <div style={{ textAlign: 'center', marginBottom: '32px', cursor: 'pointer' }} onClick={() => { setActivePhotoIndex(2); setLightboxOpen(true); }}>
                  <img
                    src="/imagetourdien/truong_ky_co_do_doan.jpg"
                    alt="Bàn ghế trường kỷ đại - Đoản ghế"
                    style={{ maxWidth: '100%', borderRadius: '12px', border: '1px solid #ebdcd0', boxShadow: '0 6px 20px rgba(0,0,0,0.08)' }}
                  />
                  <div style={{ fontSize: '0.92rem', color: '#666', marginTop: '8px' }}>
                    Bàn ghế trường kỷ đại
                  </div>
                </div>

                {/* LƯ ĐỒNG, LỌ HOA, DƠI NGẬM CHỮ THỌ (ẢNH 4) */}
                <p style={{ fontSize: '1.02rem', lineHeight: '1.85', color: '#2c1a0f', marginBottom: '16px' }}>
                  Bên cạnh tích cổ đồ chúng tôi còn chạm khắc những hình tượng lư đồng, lọ hoa.. ý chỉ sự thanh nhàn, ngắm hoa chơi cây. Đời sống tâm linh tụng kinh niệm phật, vô tư sự đời.
                </p>
                <p style={{ fontSize: '1.02rem', lineHeight: '1.85', color: '#2c1a0f', marginBottom: '16px' }}>
                  Phần riễu bàn và ghế được làm với hình tượng <strong>dơi ngậm chữ thọ</strong> có ý nghĩa cho tiền tài và sự may mắn.
                </p>
                <p style={{ fontSize: '1.02rem', lineHeight: '1.85', color: '#2c1a0f', marginBottom: '24px' }}>
                  Bộ ghế được làm theo phong cách Huế nên cùng thường được gọi là <strong>Trường kỷ Huế cổ đồ</strong>.
                </p>

                {/* HÌNH ẢNH 4: CHI TIẾT TỰA GHẾ */}
                <div style={{ textAlign: 'center', marginBottom: '24px', cursor: 'pointer' }} onClick={() => { setActivePhotoIndex(3); setLightboxOpen(true); }}>
                  <img
                    src="/imagetourdien/truong_ky_co_do_tua.jpg"
                    alt="Chi tiết tựa ghế đục tích cổ đồ"
                    style={{ maxWidth: '100%', borderRadius: '12px', border: '1px solid #ebdcd0', boxShadow: '0 6px 20px rgba(0,0,0,0.08)' }}
                  />
                  <div style={{ fontSize: '0.92rem', color: '#666', marginTop: '8px' }}>
                    Chi tiết lô tựa tam cấp đục chạm tích cổ đồ tinh xảo
                  </div>
                </div>

                {/* Ghi chú nghệ nhân nếu có */}
                {product.description && (
                  <div style={{ background: '#fdfbf7', border: '1px solid #ebdcd0', borderRadius: '12px', padding: '20px', marginTop: '24px' }}>
                    <h5 style={{ fontFamily: "'Playfair Display', serif", color: 'var(--wood-900)', fontWeight: 'bold', marginBottom: '8px' }}>
                      Đánh Giá Chuyên Môn Từ Nghệ Nhân:
                    </h5>
                    <p style={{ fontSize: '0.95rem', lineHeight: '1.8', color: '#555', margin: 0, whiteSpace: 'pre-line' }}>
                      {product.description}
                    </p>
                  </div>
                )}
              </div>
            )}

            {/* TAB 2: THÔNG SỐ & MỘC CỔ */}
            {activeTab === 'thongso' && (
              <div>
                <h4 style={{ fontFamily: "'Playfair Display', serif", color: 'var(--wood-900)', fontWeight: 'bold', marginBottom: '16px' }}>
                  Bảng Thông Số Kỹ Thuật Chi Tiết
                </h4>
                <div style={{ overflowX: 'auto' }}>
                  <table style={{ width: '100%', borderCollapse: 'collapse', fontSize: '0.95rem' }}>
                    <tbody>
                      <tr style={{ borderBottom: '1px solid #ebdcd0' }}>
                        <th style={{ background: '#fbf9f6', padding: '12px 16px', textAlign: 'left', width: '30%' }}>Tên tác phẩm:</th>
                        <td style={{ padding: '12px 16px', fontWeight: 'bold', color: '#1b100a' }}>{product.name}</td>
                      </tr>
                      <tr style={{ borderBottom: '1px solid #ebdcd0' }}>
                        <th style={{ background: '#fbf9f6', padding: '12px 16px', textAlign: 'left' }}>Chất liệu gỗ:</th>
                        <td style={{ padding: '12px 16px', fontWeight: 'bold', color: '#a01717' }}>{product.material}</td>
                      </tr>
                      <tr style={{ borderBottom: '1px solid #ebdcd0' }}>
                        <th style={{ background: '#fbf9f6', padding: '12px 16px', textAlign: 'left' }}>Kích thước:</th>
                        <td style={{ padding: '12px 16px', whiteSpace: 'pre-line' }}>{product.dimensions}</td>
                      </tr>
                      <tr style={{ borderBottom: '1px solid #ebdcd0' }}>
                        <th style={{ background: '#fbf9f6', padding: '12px 16px', textAlign: 'left' }}>Tình trạng bảo tồn:</th>
                        <td style={{ padding: '12px 16px', color: '#27ae60', fontWeight: 'bold' }}>{product.condition}</td>
                      </tr>
                      <tr style={{ borderBottom: '1px solid #ebdcd0' }}>
                        <th style={{ background: '#fbf9f6', padding: '12px 16px', textAlign: 'left' }}>Xuất xứ:</th>
                        <td style={{ padding: '12px 16px' }}>{product.origin}</td>
                      </tr>
                      <tr style={{ borderBottom: '1px solid #ebdcd0' }}>
                        <th style={{ background: '#fbf9f6', padding: '12px 16px', textAlign: 'left' }}>Kết cấu mộng:</th>
                        <td style={{ padding: '12px 16px' }}>Mộng thủ công thắt mòi truyền thống 100%, tháo rời bảo trì dễ dàng</td>
                      </tr>
                      <tr>
                        <th style={{ background: '#fbf9f6', padding: '12px 16px', textAlign: 'left' }}>Quy cách vecni:</th>
                        <td style={{ padding: '12px 16px' }}>Đánh vecni thủ công mỏng mịn, lên ten đồng tự nhiên, không độc hại</td>
                      </tr>
                    </tbody>
                  </table>
                </div>
              </div>
            )}

            {/* TAB 3: Ý NGHĨA PHONG THỦY */}
            {activeTab === 'phongthuy' && (
              <div>
                <h4 style={{ fontFamily: "'Playfair Display', serif", color: 'var(--wood-900)', fontWeight: 'bold', marginBottom: '16px' }}>
                  Giá Trị Phong Thủy & Cách Kê Phòng Khách
                </h4>
                <p style={{ fontSize: '1rem', lineHeight: '1.8', color: '#2c1a0f', marginBottom: '16px' }}>
                  Bộ bàn ghế Trường Kỷ là một trong những món nội thất mang trường năng lượng tĩnh và thanh nhã nhất của người Việt. Kê một bộ trường kỷ trong phòng khách không chỉ là thú chơi tao nhã mà còn là nơi lưu giữ gia phong:
                </p>
                <ul style={{ lineHeight: '1.8', fontSize: '0.96rem', color: '#333', paddingLeft: '20px' }}>
                  <li style={{ marginBottom: '8px' }}>
                    <strong>Tích Cổ Đồ:</strong> Tranh cổ đồ gồm đỉnh hương, bình hoa, sách cuốn đại diện cho tri thức, trí tuệ và sự bình an, cầu cho con cháu học hành đỗ đạt, gia đạo hưng thịnh.
                  </li>
                  <li style={{ marginBottom: '8px' }}>
                    <strong>Dơi Ngậm Chữ Thọ (Ngũ Phúc Lâm Môn):</strong> Con dơi trong âm Hán Việt đồng âm với chữ "Phúc", hình tượng dơi ngậm đồng tiền cổ hoặc chữ Thọ tượng trưng cho phúc lộc và sự trường thọ vẹn toàn.
                  </li>
                  <li>
                    <strong>Vị trí kê chuẩn:</strong> Kê đoản dài quay lưng vào bức tường vững chãi, mặt hướng ra cửa chính nghênh đón vượng khí, đoản ghế đối xứng tạo thế cân bằng âm dương cho ngôi nhà.
                  </li>
                </ul>
              </div>
            )}

            {/* TAB 4: BẢO HÀNH & VẬN CHUYỂN */}
            {activeTab === 'baohanh' && (
              <div>
                <h4 style={{ fontFamily: "'Playfair Display', serif", color: 'var(--wood-900)', fontWeight: 'bold', marginBottom: '16px' }}>
                  Quy Trình Đóng Gói & Bảo Hành Trọn Đời
                </h4>
                <div style={{ display: 'grid', gridTemplateColumns: 'repeat(auto-fit, minmax(280px, 1fr))', gap: '20px', marginTop: '16px' }}>
                  <div style={{ background: '#fdfbf7', border: '1px solid #ebdcd0', borderRadius: '12px', padding: '20px' }}>
                    <div style={{ display: 'flex', alignItems: 'center', gap: '8px', fontWeight: 'bold', color: 'var(--wood-900)', marginBottom: '8px' }}>
                      <Truck size={20} color="var(--gold-600)" /> Đóng gói & Vận chuyển:
                    </div>
                    <p style={{ fontSize: '0.9rem', color: '#666', lineHeight: '1.7', margin: 0 }}>
                      Tác phẩm được bọc 3 lớp bảo vệ chuyên dụng: Màng co PE chống nước, xốp nổ giảm chấn 10mm và chăn dạ bao bọc các góc đục chạm. Vận chuyển thẳng bằng xe tải riêng của cơ sở tới tận phòng khách gia đình quý khách.
                    </p>
                  </div>

                  <div style={{ background: '#fdfbf7', border: '1px solid #ebdcd0', borderRadius: '12px', padding: '20px' }}>
                    <div style={{ display: 'flex', alignItems: 'center', gap: '8px', fontWeight: 'bold', color: 'var(--wood-900)', marginBottom: '8px' }}>
                      <Award size={20} color="#27ae60" /> Cam kết bảo hành:
                    </div>
                    <p style={{ fontSize: '0.9rem', color: '#666', lineHeight: '1.7', margin: 0 }}>
                      Bảo hành chất lượng cốt gỗ chuẩn trọn đời. Cam kết không mối mọt, không nứt toác do thời tiết. Khách hàng được quyền kiểm tra mộc thực tế, đúng chất gỗ mới tiến hành thanh toán tiền.
                    </p>
                  </div>
                </div>
              </div>
            )}
          </div>
        </div>

        {/* ================= SẢN PHẨM CÙNG BỘ SƯU TẬP ================= */}
        {related.length > 0 && (
          <div>
            <div style={{ display: 'flex', justifyContent: 'space-between', alignItems: 'center', marginBottom: '24px' }}>
              <h3 style={{ fontSize: '1.5rem', color: 'var(--wood-900, #542b14)', fontFamily: "'Playfair Display', serif", margin: 0 }}>
                Hiện Vật Cùng Bộ Sưu Tập
              </h3>
              <Link to="/sanpham" style={{ color: 'var(--gold-700)', fontWeight: 'bold', fontSize: '0.9rem', textDecoration: 'none' }}>
                Xem tất cả →
              </Link>
            </div>
            <div className="grid-responsive-3">
              {related.map((p) => (
                <ProductCard key={p._id} product={p} />
              ))}
            </div>
          </div>
        )}
      </div>

      {/* ================= FULLSCREEN LIGHTBOX MODAL ================= */}
      {lightboxOpen && (
        <div
          onClick={() => setLightboxOpen(false)}
          style={{
            position: 'fixed',
            top: 0,
            left: 0,
            width: '100%',
            height: '100%',
            background: 'rgba(15, 10, 6, 0.94)',
            backdropFilter: 'blur(8px)',
            zIndex: 99999,
            display: 'flex',
            alignItems: 'center',
            justifyContent: 'center',
            flexDirection: 'column'
          }}
        >
          {/* Close button */}
          <button
            type="button"
            onClick={() => setLightboxOpen(false)}
            style={{
              position: 'absolute',
              top: '25px',
              right: '30px',
              background: 'transparent',
              border: 'none',
              color: '#ffffff',
              cursor: 'pointer',
              zIndex: 100
            }}
          >
            <X size={36} />
          </button>

          {/* Prev button */}
          <button
            type="button"
            onClick={(e) => { e.stopPropagation(); navigateLightbox(-1); }}
            style={{
              position: 'absolute',
              left: '30px',
              top: '50%',
              transform: 'translateY(-50%)',
              background: 'rgba(255, 255, 255, 0.15)',
              border: '1px solid rgba(255, 255, 255, 0.3)',
              color: '#ffffff',
              width: '50px',
              height: '50px',
              borderRadius: '50%',
              display: 'flex',
              alignItems: 'center',
              justifyContent: 'center',
              cursor: 'pointer',
              zIndex: 100
            }}
          >
            <ChevronLeft size={30} />
          </button>

          {/* Image */}
          <div onClick={(e) => e.stopPropagation()} style={{ maxWidth: '90vw', maxHeight: '80vh', display: 'flex', alignItems: 'center', justifyContent: 'center' }}>
            <img
              src={currentPhoto.src}
              alt={currentPhoto.title}
              style={{ maxWidth: '100%', maxHeight: '80vh', objectFit: 'contain', borderRadius: '8px', boxShadow: '0 15px 40px rgba(0,0,0,0.6)' }}
            />
          </div>

          {/* Next button */}
          <button
            type="button"
            onClick={(e) => { e.stopPropagation(); navigateLightbox(1); }}
            style={{
              position: 'absolute',
              right: '30px',
              top: '50%',
              transform: 'translateY(-50%)',
              background: 'rgba(255, 255, 255, 0.15)',
              border: '1px solid rgba(255, 255, 255, 0.3)',
              color: '#ffffff',
              width: '50px',
              height: '50px',
              borderRadius: '50%',
              display: 'flex',
              alignItems: 'center',
              justifyContent: 'center',
              cursor: 'pointer',
              zIndex: 100
            }}
          >
            <ChevronRight size={30} />
          </button>

          {/* Caption */}
          <div style={{ color: '#e5d7c8', fontSize: '1rem', marginTop: '16px', textAlign: 'center' }}>
            {currentPhoto.title} <span style={{ color: 'var(--gold-400)', marginLeft: '8px' }}>({activePhotoIndex + 1} / {galleryList.length})</span>
          </div>
        </div>
      )}

      {/* ================= VIDEO MODAL ================= */}
      {videoModalOpen && (
        <div
          onClick={() => setVideoModalOpen(false)}
          style={{
            position: 'fixed',
            top: 0,
            left: 0,
            width: '100%',
            height: '100%',
            background: 'rgba(0, 0, 0, 0.85)',
            backdropFilter: 'blur(6px)',
            zIndex: 99999,
            display: 'flex',
            alignItems: 'center',
            justifyContent: 'center'
          }}
        >
          <div
            onClick={(e) => e.stopPropagation()}
            style={{
              background: '#1a1a1a',
              borderRadius: '16px',
              width: '90%',
              maxWidth: '800px',
              padding: '24px',
              position: 'relative',
              boxShadow: '0 20px 50px rgba(0,0,0,0.5)'
            }}
          >
            <div style={{ display: 'flex', justifyContent: 'space-between', alignItems: 'center', marginBottom: '16px' }}>
              <h4 style={{ color: '#ffffff', margin: 0, fontSize: '1.1rem', fontFamily: "'Playfair Display', serif" }}>
                Video Giới Thiệu {product.name}
              </h4>
              <button
                type="button"
                onClick={() => setVideoModalOpen(false)}
                style={{ background: 'transparent', border: 'none', color: '#ffffff', cursor: 'pointer' }}
              >
                <X size={24} />
              </button>
            </div>
            <div style={{ position: 'relative', paddingTop: '56.25%', borderRadius: '10px', overflow: 'hidden', background: '#000' }}>
              <iframe
                src="https://www.youtube-nocookie.com/embed/dQw4w9WgXcQ?autoplay=0"
                title="Video sản phẩm"
                style={{ position: 'absolute', top: 0, left: 0, width: '100%', height: '100%', border: 'none' }}
                allowFullScreen
              />
            </div>
            <div style={{ marginTop: '14px', fontSize: '0.85rem', color: '#aaa', textAlign: 'center' }}>
              Video quay cận cảnh chất gỗ gụ mật, mộng thắt thủ công và đường nét đục chạm tinh hoa.
            </div>
          </div>
        </div>
      )}
    </div>
  );
};

export default ProductDetailPage;
`;

fs.writeFileSync(productDetailPath, code, 'utf8');
console.log('Successfully updated ProductDetailPage.jsx');
