<?php

namespace App\Command;

use App\Entity\User;
use App\Enum\UserRole;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\Argument;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Attribute\Option;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

#[AsCommand(
    name: 'app:create-user',
    description: 'Crée un utilisateur (par défaut Admin actif)',
)]
class CreateUserCommand extends Command
{
    public function __construct(
        private readonly EntityManagerInterface      $entityManager,
        private readonly UserPasswordHasherInterface $passwordHasher
    )
    {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this
            ->addArgument('email', InputArgument::REQUIRED, "Email de connexion")
            ->addArgument('password', InputArgument::REQUIRED, "Mot de passe")
            ->addOption('role', null, InputOption::VALUE_OPTIONAL, 'ROLE_ADMIN|ROLE_INSTRUCTOR|ROLE_DISPATCHER|ROLE_ENGINEER', 'ROLE_ADMIN')
            ->addOption('first-name', null, InputOption::VALUE_OPTIONAL, 'Prénom', 'Admin')
            ->addOption('last-name', null, InputOption::VALUE_OPTIONAL, 'Nom', 'Ops');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);
        $email = (string)$input->getArgument('email');
        $plainPassword = (string)$input->getArgument('password');

        $role = UserRole::tryFrom((string)$input->getOption('role'));
        if ($role == null) {
            $io->error("Rôle invalide. Valeurs : ROLE_ADMIN, ROLE_INSTRUCTOR, ROLE_DISPATCHER, ROLE_ENGINEER");
            return Command::FAILURE;
        }

        $user = new User();
        $user->setEmail($email);
        $user->setFirstName((string)$input->getOption('first-name'));
        $user->setLastName((string)$input->getOption('last-name'));
        $user->setUserRole($role);
        $user->setIsActive(true);
        $user->setPassword($this->passwordHasher->hashPassword($user, $plainPassword));

        $this->entityManager->persist($user);
        $this->entityManager->flush();

        $io->success(sprintf("Utilisateur %s créé avec le rôle %s.", $email, $role->label()));

        return Command::SUCCESS;
    }

//    public function __invoke(
//        SymfonyStyle                               $io,
//        #[Argument('Argument description')] string $arg = '',
//        #[Option('Option description')] bool       $enable = false,
//    ): int
//    {
//        $io->note(sprintf('The value of $arg is: %s', var_export($arg, true)));
//        $io->note(sprintf('The value of $enable is: %s', var_export($enable, true)));
//
//        $io->success('You have a new command! Now make it your own! Pass --help to see your options.');
//
//        return Command::SUCCESS;
//    }
}
