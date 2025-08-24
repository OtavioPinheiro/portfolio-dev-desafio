<?php
    $socials = [
        ['name' => 'Linkedin', 'link' => 'http://linkedin.com', 'alt' => 'Linkedin Logo', 'image' => './assets/linkedin-logo.svg'],
        ['name' => 'Instagram', 'link' => 'http://instagram.com', 'alt' => 'Instagram Logo', 'image' => './assets/instagram-logo.svg'],
        ['name' => 'GitHub', 'link' => 'http://github.com', 'alt' => 'GitHub Logo', 'image' => './assets/github-logo.svg'],
        ['name' => 'E-mail', 'link' => 'mailto:exemplo@dominio.com', 'alt' => 'Enviar e-mail', 'image' => './assets/e-mail-logo.svg'],
    ];
?>

<footer class="h-[787px] bg-[url(./assets/top-background.svg)] bg-no-repeat bg-cover flex-1">
    <section class="mt-[128px] m-auto flex flex-col items-center justify-middle">
        <p class="text-[var(--main-purple)] text-xl">Contato</p>
        <h2 class="text-2xl text-[var(--base-gray-100)] mt-[8px] font-bold font-[family-name:var(--asap)]">Gostou do meu trabalho?</h2>
        <p class="text-base text-[var(--base-gray-300)] mt-[20px] font-[family-name:var(--maven-pro)]">Entre em contato ou acompanhe as minhas redes sociais!</p>
    </section>

    <ul class="w-[400px] mt-[48px] mb-[200px] m-auto flex flex-col items-center justify-middle gap-[16px]">
        <?php foreach($socials as $social): ?>
            <li class="w-[400px] h-[68px] bg-[var(--base-gray-400)] flex flex-row items-center justify-middle rounded-lg p-[20px] border-2 border-transparent hover:border-2 hover:border-[var(--main-blue)] duration-300 ease-in-out">
                <a class="flex flex-row" href="<?=$social['link']?>" target="_blank">
                    <img class="" src="<?=$social['image']?>" alt="<?=$social['alt']?>">
                    <p class="w-80 px-[12px] text-[var(--base-gray-200)] text-base font-[family-name:var(--maven-pro)] font-semibold"><?=$social['name']?></p>
                    <img class="" src="./assets/arrowUpRight.svg" alt="Arrow Up Right">
                </a>
            </li>
        <?php endforeach; ?>
    </ul>
</footer>