(function (window, document) {
  'use strict';

  function captionFrom(text) {
    if (!text) return '';
    return String(text).split('\n')[0] || String(text);
  }

  function textWithoutUrlLine(text, url) {
    if (!text || !url) return text || '';
    var sharedUrl = String(url).trim();
    var lines = String(text).split('\n');
    if (lines[lines.length - 1].trim() === sharedUrl) {
      lines.pop();
      return lines.join('\n') + '\n';
    }
    return String(text);
  }

  function platformUrl(platform, text, url) {
    // alert(url);
    var platformText = platform === 'linkedin' ? textWithoutUrlLine(text, url) : (text || '');
    var encodedText = encodeURIComponent(platformText);
    var encodedUrl = encodeURIComponent(url || '');
    var map = {
      linkedin: 'https://www.linkedin.com/sharing/share-offsite/?url=' + encodedUrl + (encodedText ? '&text=' + encodedText : ''),
      instagram: 'https://www.instagram.com/',
      facebook: 'https://www.facebook.com/sharer.php?u=' + encodedUrl + (encodedText ? '&quote=' + encodedText : ''),
      x: 'https://twitter.com/intent/tweet?text=' + encodedText,
      twitter: 'https://twitter.com/intent/tweet?text=' + encodedText,
      whatsapp: 'https://wa.me/?text=' + encodedText
    };
    console.log(map);
    return map[platform] || url;
  }

  function copyText(text) {
    if (!text) {
      return;
    }

    if (navigator.clipboard && navigator.clipboard.writeText) {
      navigator.clipboard.writeText(text).catch(function () {
        fallbackCopy(text);
      });
      return;
    }

    fallbackCopy(text);
  }

  function fallbackCopy(text) {
    var field = document.createElement('textarea');
    field.value = text;
    field.setAttribute('readonly', '');
    field.style.position = 'fixed';
    field.style.left = '-9999px';
    document.body.appendChild(field);
    field.select();
    try {
      document.execCommand('copy');
    } catch (e) {}
    document.body.removeChild(field);
  }

  function toast(message) {
    var el = document.getElementById('f4g-share-toast');
    if (!el) {
      el = document.createElement('div');
      el.id = 'f4g-share-toast';
      el.style.cssText = 'position:fixed;left:50%;bottom:24px;transform:translateX(-50%) translateY(120px);background:#1a3568;color:#fff;padding:12px 16px;border-radius:10px;font:600 13px/1.4 "DM Sans",sans-serif;z-index:9000;max-width:min(420px,calc(100% - 32px));box-shadow:0 10px 30px rgba(0,0,0,.2);opacity:0;transition:all .2s ease;';
      document.body.appendChild(el);
    }

    el.textContent = message;
    el.style.opacity = '1';
    el.style.transform = 'translateX(-50%) translateY(0)';
    clearTimeout(el._hide);
    el._hide = setTimeout(function () {
      el.style.opacity = '0';
      el.style.transform = 'translateX(-50%) translateY(120px)';
    }, 3200);
  }

  function openWindow(shareUrl, sized) {
    if (sized) {
      window.open(shareUrl, '_blank', 'noopener,noreferrer,width=700,height=600');
      return;
    }

    window.open(shareUrl, '_blank', 'noopener,noreferrer');
  }

  function openShare(platform, text, url, fallbackHref) {
    var body = text || url || '';

    if (platform === 'copy') {
      copyText(body);
      toast('Share text copied.');
      return;
    }

    if (platform === 'instagram' || platform === 'linkedin' || platform === 'facebook') {
      copyText(body);

      if (navigator.share) {
        var platformBody = platform === 'linkedin' ? textWithoutUrlLine(body, url) : body;
        navigator.share({ title: captionFrom(body) || 'Force4Good', text: platformBody, url: url || undefined }).catch(function () {
          openWindow(platformUrl(platform, body, url), platform === 'linkedin');
        });
        toast(
          platform === 'facebook'
            ? 'Share text copied — paste it in Facebook post.'
            : platform === 'instagram'
              ? 'Share text copied — choose Instagram and paste it.'
              : 'Share text copied — paste it into the LinkedIn post.'
        );
        return;
      }

      openWindow(platformUrl(platform, body, url), platform === 'linkedin');  
      toast(
          platform === 'facebook'
            ? 'Share text copied — paste it in Facebook post.'
            : platform === 'instagram'
              ? 'Share text copied — choose Instagram and paste it.'
              : 'Share text copied — paste it into the LinkedIn post.'
        );
      return;
    }

    openWindow(fallbackHref || platformUrl(platform, body, url), true);
  }

  function shareLink(platform, url, message, file) {
    var normalizedPlatform = String(platform || '').toLowerCase();
    var platformText = ['x', 'twitter', 'whatsapp'].indexOf(normalizedPlatform) !== -1 ? url : '';
    var fallbackUrl = platformUrl(normalizedPlatform, platformText, url);

    copyText(url);
    toast(message || 'Link copied.');

    if (normalizedPlatform === 'copy') {
      return;
    }

   

    if (navigator.share) {
      var shareData = file && navigator.canShare && navigator.canShare({ files: [file] })
        ? { files: [file] }
        : { url: url };

      navigator.share(shareData).catch(function (error) {
        if (error.name === 'AbortError') {
          openWindow(fallbackUrl, false);
          return;
        }

        openWindow(fallbackUrl, false);
      });
      return;
    }

    openWindow(fallbackUrl, false);
  }

  window.Force4GoodShare = {
    platformUrl: platformUrl,
    openShare: openShare,
    shareLink: shareLink,
    copyText: copyText
  };
})(window, document);
