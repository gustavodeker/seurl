<?php
$footerYear = date('Y');
?>
<footer class="site-footer" style="background:#16231f;color:#d1e7dc;padding:36px 0 24px;margin-top:40px;">
    <div class="container" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:24px;">
        <div>
            <p style="margin:0 0 8px;font-size:18px;font-weight:800;color:#fff;">Seurl</p>
            <p style="margin:0;font-size:14px;line-height:1.5;">Encurtador de URL gratuito e rápido. Links curtos, QR Codes e acompanhamento de cliques para campanhas, redes sociais e WhatsApp.</p>
        </div>
        <div>
            <p style="margin:0 0 8px;font-weight:700;color:#fff;">Ferramenta</p>
            <ul style="list-style:none;margin:0;padding:0;font-size:14px;display:grid;gap:6px;">
                <li><a href="/" style="color:#d1e7dc;">Encurtar URL</a></li>
                <li><a href="/index.php?page=planos" style="color:#d1e7dc;">Planos e preços</a></li>
                <li><a href="/index.php?page=cadastro" style="color:#d1e7dc;">Criar conta grátis</a></li>
                <li><a href="/blog" style="color:#d1e7dc;">Blog</a></li>
            </ul>
        </div>
        <div>
            <p style="margin:0 0 8px;font-weight:700;color:#fff;">Institucional</p>
            <ul style="list-style:none;margin:0;padding:0;font-size:14px;display:grid;gap:6px;">
                <li><a href="/index.php?page=sobre" style="color:#d1e7dc;">Sobre</a></li>
                <li><a href="/index.php?page=contato" style="color:#d1e7dc;">Contato</a></li>
                <li><a href="/index.php?page=termos" style="color:#d1e7dc;">Termos de uso</a></li>
                <li><a href="/index.php?page=privacidade" style="color:#d1e7dc;">Política de privacidade</a></li>
            </ul>
        </div>
        <div>
            <p style="margin:0 0 8px;font-weight:700;color:#fff;">Artigos populares</p>
            <ul style="list-style:none;margin:0;padding:0;font-size:14px;display:grid;gap:6px;">
                <li><a href="/blog/o-que-e-um-encurtador-de-url" style="color:#d1e7dc;">O que é um encurtador de URL</a></li>
                <li><a href="/blog/url-curta-seo" style="color:#d1e7dc;">URLs curtas ajudam no SEO?</a></li>
                <li><a href="/blog/link-curto-whatsapp" style="color:#d1e7dc;">Links curtos no WhatsApp</a></li>
                <li><a href="/blog/link-curto-qr-code" style="color:#d1e7dc;">Links curtos e QR Code</a></li>
            </ul>
        </div>
    </div>
    <div class="container" style="margin-top:20px;padding-top:16px;border-top:1px solid rgba(255,255,255,0.15);font-size:13px;color:#a8c4b6;">
        <p style="margin:0;">&copy; <?= (int) $footerYear ?> Seurl &ndash; Encurtador de URL. Todos os direitos reservados.</p>
    </div>
</footer>