<?php

namespace App\Command;

use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

#[AsCommand(
    name: 'app:create-user',
    description: 'Créer un nouvel utilisateur',
)]
class CreateUserCommand extends Command
{
    public function __construct(
        private readonly UserPasswordHasherInterface $passwordHasher,
        private readonly EntityManagerInterface $entityManager,
    ) {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this
            ->addOption('email', null, InputOption::VALUE_REQUIRED, 'Email de l\'utilisateur')
            ->addOption('pseudo', null, InputOption::VALUE_REQUIRED, 'Pseudo de l\'utilisateur')
            ->addOption('password', null, InputOption::VALUE_REQUIRED, 'Mot de passe en clair')
            ->addOption('admin', null, InputOption::VALUE_NONE, 'Attribuer le rôle ROLE_ADMIN');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);

        $email = trim((string) ($input->getOption('email') ?? $io->ask('Email')));
        $pseudo = trim((string) ($input->getOption('pseudo') ?? $io->ask('Pseudo')));
        $plainPassword = trim((string) ($input->getOption('password') ?? $io->askHidden('Mot de passe')));

        if (!$email || !$pseudo || !$plainPassword) {
            $io->error('Email, pseudo et mot de passe sont obligatoires.');
            return Command::FAILURE;
        }

        $user = new User();
        $user->setEmail($email);
        $user->setPseudo($pseudo);
        $user->setPassword($this->passwordHasher->hashPassword($user, $plainPassword));

        if ($input->getOption('admin')) {
            $user->setRoles(['ROLE_ADMIN']);
        }

        $this->entityManager->persist($user);
        $this->entityManager->flush();

        $io->success(sprintf('Utilisateur "%s" créé avec succès (id: %d).', $email, $user->getId()));

        return Command::SUCCESS;
    }
}
