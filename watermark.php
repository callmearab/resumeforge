<!-- ============================================================
     SITE WATERMARK — shown on website UI only, never on resume/CV
     ============================================================ -->
<div id="site-watermark">
  <span class="wm-inner">
    <span class="wm-heart">❤️</span>
    Made with
    <span class="wm-heart anim">❤️</span>
    by
    <span class="wm-name">Samiullah Mohammadi</span>
  </span>
</div>

<style>
#site-watermark {
  position: fixed;
  bottom: 18px;
  left: 50%;
  transform: translateX(-50%);
  z-index: 9998;
  pointer-events: none;
  user-select: none;
  animation: wm-fadein 1.2s cubic-bezier(0.4,0,0.2,1) both;
  animation-delay: 0.8s;
}

@keyframes wm-fadein {
  from { opacity: 0; transform: translateX(-50%) translateY(10px); }
  to   { opacity: 1; transform: translateX(-50%) translateY(0); }
}

.wm-inner {
  display: inline-flex;
  align-items: center;
  gap: 5px;
  padding: 7px 18px 7px 14px;
  background: rgba(8, 15, 30, 0.82);
  border: 1px solid rgba(201, 168, 76, 0.25);
  border-radius: 100px;
  backdrop-filter: blur(14px);
  -webkit-backdrop-filter: blur(14px);
  box-shadow:
    0 4px 24px rgba(0,0,0,0.45),
    0 0 0 1px rgba(255,255,255,0.04) inset,
    0 0 18px rgba(201,168,76,0.08);
  font-family: 'DM Sans', 'Segoe UI', sans-serif;
  font-size: 0.78rem;
  font-weight: 400;
  color: rgba(148, 163, 184, 0.85);
  letter-spacing: 0.01em;
  white-space: nowrap;
  transition: box-shadow 0.3s, border-color 0.3s;
}

.wm-inner:hover {
  border-color: rgba(201,168,76,0.55);
  box-shadow:
    0 8px 32px rgba(0,0,0,0.5),
    0 0 0 1px rgba(255,255,255,0.06) inset,
    0 0 28px rgba(201,168,76,0.15);
}

/* Beating heart animation */
.wm-heart {
  font-size: 0.82rem;
  display: inline-block;
  line-height: 1;
}

.wm-heart.anim {
  animation: wm-heartbeat 1.4s ease-in-out infinite;
  transform-origin: center;
}

@keyframes wm-heartbeat {
  0%   { transform: scale(1);    }
  14%  { transform: scale(1.25); }
  28%  { transform: scale(1);    }
  42%  { transform: scale(1.15); }
  70%  { transform: scale(1);    }
  100% { transform: scale(1);    }
}

/* Name highlight */
.wm-name {
  font-weight: 600;
  font-size: 0.8rem;
  background: linear-gradient(135deg, #e8c97a, #c9a84c);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  background-clip: text;
  letter-spacing: 0.02em;
  margin-left: 2px;
}

/* Hide on print — NEVER appears on CV */
@media print {
  #site-watermark { display: none !important; }
}
</style>
