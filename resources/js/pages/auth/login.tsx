import InputError from '@/components/input-error';
import TextLink from '@/components/text-link';
import { Button } from '@/components/ui/button';
import { Checkbox } from '@/components/ui/checkbox';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Form, Head } from '@inertiajs/react';
import { LoaderCircle, Shield, Zap, Users } from 'lucide-react';

interface LoginProps {
    status?: string;
    canResetPassword: boolean;
}

export default function Login({ status, canResetPassword }: LoginProps) {
    return (
        <>
            <Head title="Log in" />
            
            <div className="min-h-screen flex">
                {/* Left Side - Green Gradient */}
            <div className="hidden lg:flex lg:w-1/2 relative overflow-hidden">
                {/* Background Image */}
                <img 
                    src="/image/login_template.png" 
                    alt="Login Background" 
                    className="absolute inset-0 w-full h-full object-cover"
                />

                {/* Green Gradient Overlay */}
                <div className="absolute inset-0 bg-gradient-to-br from-green-700/90 via-green-800/90 to-green-900/90" />
            </div>


                {/* Right Side - Login Form */}
                <div className="w-full lg:w-1/2 flex items-center justify-center p-8 bg-background">
                    <div className="w-full max-w-md space-y-8">
                        {/* Header */}
                        <div className="text-center space-y-6 mb-8">
                            <div className="flex justify-center">
                                <img 
                                    src="/image/logo-santri-unu-purwokerto.png" 
                                    alt="SANTRI UNU Purwokerto" 
                                    className="h-16 w-auto"
                                />
                            </div>
                        </div>

                        {/* Status message */}
                        {status && (
                            <div className="p-4 text-center text-sm font-medium text-green-800 dark:text-green-400 bg-green-50 dark:bg-green-950/50 border border-green-200 dark:border-green-800 rounded-lg">
                                {status}
                            </div>
                        )}

                        {/* Login Form */}
                        <Form method="post" action={route('login')} resetOnSuccess={['password']} className="space-y-6">
                            {({ processing, errors }) => (
                                <>
                                    <div className="space-y-4">
                                        <div className="space-y-2">
                                            <Label htmlFor="email" className="text-sm font-medium text-foreground">
                                                Email address
                                            </Label>
                                            <Input
                                                id="email"
                                                type="email"
                                                name="email"
                                                required
                                                autoFocus
                                                tabIndex={1}
                                                autoComplete="email"
                                                placeholder="email@example.com"
                                                className="h-11"
                                            />
                                            <InputError message={errors.email} />
                                        </div>

                                        <div className="space-y-2">
                                            <div className="flex items-center justify-between">
                                                <Label htmlFor="password" className="text-sm font-medium text-foreground">
                                                    Password
                                                </Label>
                                                {canResetPassword && (
                                                    <TextLink 
                                                        href={route('password.request')} 
                                                        className="text-sm text-green-800 dark:text-green-400 hover:text-green-700 dark:hover:text-green-300" 
                                                        tabIndex={5}
                                                    >
                                                        Forgot password?
                                                    </TextLink>
                                                )}
                                            </div>
                                            <Input
                                                id="password"
                                                type="password"
                                                name="password"
                                                required
                                                tabIndex={2}
                                                autoComplete="current-password"
                                                placeholder="Password"
                                                className="h-11"
                                            />
                                            <InputError message={errors.password} />
                                        </div>

                                        <div className="flex items-center space-x-3">
                                            <Checkbox id="remember" name="remember" tabIndex={3} />
                                            <Label htmlFor="remember" className="text-sm text-muted-foreground cursor-pointer">
                                                Remember me
                                            </Label>
                                        </div>
                                    </div>

                                    <Button 
                                        type="submit" 
                                        className="w-full h-11 bg-gradient-to-r from-green-700 to-green-800 hover:from-green-600 hover:to-green-700 dark:from-green-700 dark:to-green-800 dark:hover:from-green-600 dark:hover:to-green-700 text-white font-medium shadow-lg transition-all duration-200" 
                                        tabIndex={4} 
                                        disabled={processing}
                                    >
                                        {processing && <LoaderCircle className="mr-2 h-4 w-4 animate-spin" />}
                                        Log in
                                    </Button>

                                    <div className="text-center text-sm text-muted-foreground">
                                        Don't have an account?{' '}
                                        <TextLink 
                                            href={route('register')} 
                                            className="text-green-800 dark:text-green-400 hover:text-green-700 dark:hover:text-green-300 font-medium"
                                            tabIndex={6}
                                        >
                                            Sign up
                                        </TextLink>
                                    </div>
                                </>
                            )}
                        </Form>
                    </div>
                </div>
            </div>
        </>
    );
}