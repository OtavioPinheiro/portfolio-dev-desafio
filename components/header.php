<?php
    $techs = [
        ['name' => 'GitHub', 'cor' => 'green'],
        ['name' => 'PHP', 'cor' => 'purple'],
        ['name' => 'CSS', 'cor' => 'blue'],
        ['name' => 'HTML', 'cor' => 'red'],
        ['name' => 'Javascript', 'cor' => 'yellow']
    ];
?>

<header class="h-[682px] bg-[url(./assets/top-background.svg)] bg-no-repeat bg-cover flex-1">
    <section class="flex flex-col items-center justify-middle text-[var(--base-gray-200)] mt-[120px] m-auto w-[680px] text-center">
        <div class="h-[96px] w-[96px] rounded-[50%] border-2 border-[var(--main-red)] flex items-center justify-middle">
            <img src="./assets/profile.png" class="h-[86px] w-[86px] rounded-[50%] m-auto" alt="imagem do perfil">
        </div>
        <div class="flex flex-col items-center mt-[56px]">
            <p class="text-xl">Hello World! Meu nome é <span class="text-[var(--main-red)]">Otávio Pinheiro</span> e sou</p>
            <h1 class="text-6xl text-[var(--base-gray-100)] mt-[8px] font-bold font-[family-name:var(--asap)]">Desenvolvedor PHP</h1>
            <p class="text-sm text-[var(--base-gray-300)] mt-[20px] font-[family-name:var(--maven-pro)]">Transformo necessidades em aplicações reais, envolventes e funcionais. Desenvolvo sistemas através da minha paixão pela tecnologia, contribuindo com soluções inovadoras e eficazes para desafios complexos.</p>
        </div>
        <div class="flex gap-[12px] mt-[80px] mb-[128px]">
            <?php foreach($techs as $tech): ?>
                <div class="space-x-1">
                    <span class="bg-[var(--main-<?=$tech['cor']?>)] text-[var(--base-gray-500)] rounded-xl text-md font-bold px-[12px] py-[4px]"><?=$tech['name']?></span>
                </div>
            <?php endforeach; ?>
        </div>
    </section>
</header>