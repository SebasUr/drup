<?php

use Twig\Environment;
use Twig\Error\LoaderError;
use Twig\Error\RuntimeError;
use Twig\Extension\CoreExtension;
use Twig\Extension\SandboxExtension;
use Twig\Markup;
use Twig\Sandbox\SecurityError;
use Twig\Sandbox\SecurityNotAllowedTagError;
use Twig\Sandbox\SecurityNotAllowedFilterError;
use Twig\Sandbox\SecurityNotAllowedFunctionError;
use Twig\Source;
use Twig\Template;
use Twig\TemplateWrapper;

/* themes/custom/bookstore_theme/templates/page.html.twig */
class __TwigTemplate_ea4fcabf11430520f1edb7fdba087590 extends Template
{
    private Source $source;
    /**
     * @var array<string, Template>
     */
    private array $macros = [];

    public function __construct(Environment $env)
    {
        parent::__construct($env);

        $this->source = $this->getSourceContext();

        $this->parent = false;

        $this->blocks = [
        ];
        $this->sandbox = $this->extensions[SandboxExtension::class];
        $this->checkSecurity();
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 4
        yield "<!DOCTYPE html>
<html";
        // line 5
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["html_attributes"] ?? null), "html", null, true);
        yield ">
  <head>
    <head-placeholder token=\"";
        // line 7
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["placeholder_token"] ?? null), "html", null, true);
        yield "\">
    <title>";
        // line 8
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar($this->extensions['Drupal\Core\Template\TwigExtension']->safeJoin($this->env, ($context["head_title"] ?? null), " | "));
        yield "</title>
    <css-placeholder token=\"";
        // line 9
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["placeholder_token"] ?? null), "html", null, true);
        yield "\">
    <js-placeholder token=\"";
        // line 10
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["placeholder_token"] ?? null), "html", null, true);
        yield "\">
  </head>
  <body";
        // line 12
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["attributes"] ?? null), "addClass", [((($context["has_hero"] ?? null)) ? ("has-hero") : (""))], "method", false, false, true, 12), "html", null, true);
        yield ">
    <a href=\"#main-content\" class=\"visually-hidden focusable skip-link\">";
        // line 13
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar(t("Skip to main content"));
        yield "</a>
    <header class=\"site-header\">
      <div class=\"site-branding\">
        <a href=\"/\" class=\"logo\">MyBookstore</a>
      </div>
      ";
        // line 18
        if (CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "primary_menu", [], "any", false, false, true, 18)) {
            // line 19
            yield "        <nav class=\"primary-nav\" aria-label=\"Main navigation\">";
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "primary_menu", [], "any", false, false, true, 19), "html", null, true);
            yield "</nav>
      ";
        }
        // line 21
        yield "      <div class=\"site-actions\">
        <a class=\"action-btn\" href=\"/products\">Browse Catalog</a>
        <a class=\"action-btn\" href=\"/cart\">Cart</a>
        ";
        // line 24
        if (($context["logged_in"] ?? null)) {
            // line 25
            yield "          <a class=\"action-btn\" href=\"/user\">Account</a>
          <a class=\"action-btn\" href=\"/user/logout\">Logout</a>
        ";
        } else {
            // line 28
            yield "          <a class=\"action-btn\" href=\"/user/login\">Login</a>
          <a class=\"action-btn\" href=\"/user/register\">Sign Up</a>
        ";
        }
        // line 31
        yield "      </div>
    </header>

    ";
        // line 34
        if (($context["has_hero"] ?? null)) {
            // line 35
            yield "      <section class=\"hero\">
        <div class=\"hero-inner\">
          <h1 class=\"hero-title\">Discover Your Next Favorite Book</h1>
          <p class=\"hero-tagline\">Curated reads, best-sellers, and indie gems updated daily.</p>
          <div class=\"hero-quotes\">
            <figure class=\"hero-quote\">
              <blockquote>“A room without books is like a body without a soul.”</blockquote>
              <figcaption>— Cicero</figcaption>
            </figure>
            <figure class=\"hero-quote\">
              <blockquote>“So many books, so little time.”</blockquote>
              <figcaption>— Frank Zappa</figcaption>
            </figure>
            <figure class=\"hero-quote\">
              <blockquote>“You can never get a cup of tea large enough or a book long enough to suit me.”</blockquote>
              <figcaption>— C.S. Lewis</figcaption>
            </figure>
          </div>
          <div class=\"hero-cta-note\">Use the navigation to explore the catalog and manage your collection.</div>
        </div>
      </section>
    ";
        }
        // line 57
        yield "
    ";
        // line 58
        if (CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "highlighted", [], "any", false, false, true, 58)) {
            yield "<div class=\"highlighted\">";
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "highlighted", [], "any", false, false, true, 58), "html", null, true);
            yield "</div>";
        }
        // line 59
        yield "
    <main id=\"main-content\" class=\"layout\">
      <div class=\"content-wrapper\">
        <div class=\"content\" role=\"main\">
          ";
        // line 63
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "content", [], "any", false, false, true, 63), "html", null, true);
        yield "
        </div>
        ";
        // line 65
        if (CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "sidebar_first", [], "any", false, false, true, 65)) {
            // line 66
            yield "          <aside class=\"sidebar-first\" aria-label=\"Filters\">";
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "sidebar_first", [], "any", false, false, true, 66), "html", null, true);
            yield "</aside>
        ";
        }
        // line 68
        yield "        ";
        if (CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "sidebar_second", [], "any", false, false, true, 68)) {
            // line 69
            yield "          <aside class=\"sidebar-second\">";
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "sidebar_second", [], "any", false, false, true, 69), "html", null, true);
            yield "</aside>
        ";
        }
        // line 71
        yield "      </div>
      ";
        // line 72
        if (CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "promo", [], "any", false, false, true, 72)) {
            // line 73
            yield "        <section class=\"promo-band\">";
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "promo", [], "any", false, false, true, 73), "html", null, true);
            yield "</section>
      ";
        }
        // line 75
        yield "    </main>

    <footer class=\"site-footer\">
      <div class=\"footer-inner\">
        <div class=\"footer-brand\">&copy; ";
        // line 79
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->extensions['Twig\Extension\CoreExtension']->formatDate("now", "Y"), "html", null, true);
        yield " MyBookstore</div>
        <div class=\"footer-menu\">";
        // line 80
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "footer", [], "any", false, false, true, 80), "html", null, true);
        yield "</div>
      </div>
    </footer>
    <js-bottom-placeholder token=\"";
        // line 83
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["placeholder_token"] ?? null), "html", null, true);
        yield "\">
  </body>
</html>
";
        $this->env->getExtension('\Drupal\Core\Template\TwigExtension')
            ->checkDeprecations($context, ["html_attributes", "placeholder_token", "head_title", "attributes", "has_hero", "page", "logged_in"]);        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "themes/custom/bookstore_theme/templates/page.html.twig";
    }

    /**
     * @codeCoverageIgnore
     */
    public function isTraitable(): bool
    {
        return false;
    }

    /**
     * @codeCoverageIgnore
     */
    public function getDebugInfo(): array
    {
        return array (  201 => 83,  195 => 80,  191 => 79,  185 => 75,  179 => 73,  177 => 72,  174 => 71,  168 => 69,  165 => 68,  159 => 66,  157 => 65,  152 => 63,  146 => 59,  140 => 58,  137 => 57,  113 => 35,  111 => 34,  106 => 31,  101 => 28,  96 => 25,  94 => 24,  89 => 21,  83 => 19,  81 => 18,  73 => 13,  69 => 12,  64 => 10,  60 => 9,  56 => 8,  52 => 7,  47 => 5,  44 => 4,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "themes/custom/bookstore_theme/templates/page.html.twig", "/var/www/html/web/themes/custom/bookstore_theme/templates/page.html.twig");
    }
    
    public function checkSecurity()
    {
        static $tags = ["if" => 18];
        static $filters = ["escape" => 5, "safe_join" => 8, "t" => 13, "date" => 79];
        static $functions = [];

        try {
            $this->sandbox->checkSecurity(
                ['if'],
                ['escape', 'safe_join', 't', 'date'],
                [],
                $this->source
            );
        } catch (SecurityError $e) {
            $e->setSourceContext($this->source);

            if ($e instanceof SecurityNotAllowedTagError && isset($tags[$e->getTagName()])) {
                $e->setTemplateLine($tags[$e->getTagName()]);
            } elseif ($e instanceof SecurityNotAllowedFilterError && isset($filters[$e->getFilterName()])) {
                $e->setTemplateLine($filters[$e->getFilterName()]);
            } elseif ($e instanceof SecurityNotAllowedFunctionError && isset($functions[$e->getFunctionName()])) {
                $e->setTemplateLine($functions[$e->getFunctionName()]);
            }

            throw $e;
        }

    }
}
